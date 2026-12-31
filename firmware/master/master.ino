// =====================================================================
//  MASTER  -  Smart Farming Desa
//  Tugas Master:
//   1. Membaca flow meter dan mengendalikan relay secara lokal
//   2. Menerima data kelembapan tanah dari Slave 2 via ESP-NOW
//   3. Mengunggah data ke Firebase (/Monitoring)
//   4. Membaca pengaturan dan mengendalikan katup (otomatis / jadwal / manual)
// =====================================================================
#include <WiFi.h>
#include <esp_now.h>
#include <time.h>
#include <Firebase_ESP_Client.h>
#include <addons/TokenHelper.h>   // untuk menampilkan status token login di Serial
#include "secrets.h"

// ---------------------------------------------------------------------
// 1. PENGATURAN YANG HARUS KAMU ISI
// ---------------------------------------------------------------------
// Isi di secrets.h lokal berdasarkan secrets.example.h.
// ---------------------------------------------------------------------
// 2. PARAMETER LOGIKA (boleh disesuaikan)
// ---------------------------------------------------------------------
const unsigned long INTERVAL_MONITORING = 5000;   // kirim data sensor ke Firebase tiap 5 detik
const unsigned long INTERVAL_KONTROL    = 3000;   // cek pengaturan & kendalikan relay tiap 3 detik
const unsigned long TIMEOUT_SLAVE2      = 15000;  // Slave 2 dianggap mati jika 15 detik tanpa data
const unsigned long TIMEOUT_FAILSAFE    = 15000;  // katup ditutup jika loop kontrol macet
const unsigned long TIMEOUT_FIREBASE    = 60000;  // semua mode berhenti jika 60 detik gagal membaca Firebase

const int           HISTERESIS          = 10;     // otomatis: siram sampai kelembapan >= batas + 10%
const unsigned long MAKS_SIRAM_MS       = 30UL * 60UL * 1000UL;  // maksimal 30 menit menyiram terus-menerus
const unsigned long ISTIRAHAT_MS        = 30UL * 60UL * 1000UL;  // lalu istirahat 30 menit (jaga-jaga sensor rusak)

const long GMT_OFFSET_DETIK = 7 * 3600;           // WIB = UTC+7

// Hardware yang sebelumnya terhubung ke Slave 1
const int RELAY_CABANG_1 = 22;
const int RELAY_CABANG_2 = 23;
const int PIN_FLOW_1 = 32;
const int PIN_FLOW_2 = 33;
const int CABANG_ON = LOW;
const int CABANG_OFF = HIGH;
const float KONSTANTA_FLOW = 7.5;

// ---------------------------------------------------------------------
// 3. STRUKTUR DATA ESP-NOW (HARUS SAMA PERSIS DI SEMUA ESP32)
// ---------------------------------------------------------------------
typedef struct paket_sensor_t {
  uint8_t sumber;            // 2 = Slave 2 (tanah)
  float kelembabanTanah;
  float debitCabang1;
  float debitCabang2;
} paket_sensor_t;

// ---------------------------------------------------------------------
// 4. VARIABEL
// ---------------------------------------------------------------------
FirebaseData fbdo;
FirebaseAuth auth;
FirebaseConfig config;

// Data dari slave (diisi di callback ESP-NOW)
volatile float kelembaban = 0.0;
volatile float debit1 = 0.0;
volatile float debit2 = 0.0;
volatile bool  adaDataTanah = false;
volatile unsigned long waktuSlave2 = 0;   // kapan terakhir terima dari Slave 2

volatile unsigned int pulseCount1 = 0;
volatile unsigned int pulseCount2 = 0;
unsigned long waktuBacaFlow = 0;
volatile unsigned long waktuKontrolTerakhir = 0;
bool fungsiLokalSiap = false;
bool relayC1Nyala = false;
bool relayC2Nyala = false;
portMUX_TYPE relayMux = portMUX_INITIALIZER_UNLOCKED;

// Pengaturan dari Firebase (disimpan agar tetap jalan walau internet putus sebentar)
String modeAktif = "manual";
int    batasKering = 30;
int    batasBasah = 70;
String jadwalMulai[3];
String jadwalSelesai[3];
bool   katupManual[2] = {false, false};   // cabang1, cabang2
unsigned long waktuBacaOK = 0;                   // kapan terakhir sukses baca Firebase
bool pengaturanValid = false;

// Status mode otomatis
bool sedangSiramAuto = false;
unsigned long mulaiSiramAuto = 0;
bool dalamIstirahat = false;
unsigned long mulaiIstirahat = 0;
String modeSebelumnya = "";

unsigned long waktuMonitoring = 0;
unsigned long waktuKontrol = 0;

void IRAM_ATTR hitungPulsa1() { pulseCount1 = pulseCount1 + 1; }
void IRAM_ATTR hitungPulsa2() { pulseCount2 = pulseCount2 + 1; }

void aturRelay(bool c1, bool c2) {
  bool berubah;
  portENTER_CRITICAL(&relayMux);
  digitalWrite(RELAY_CABANG_1, c1 ? CABANG_ON : CABANG_OFF);
  digitalWrite(RELAY_CABANG_2, c2 ? CABANG_ON : CABANG_OFF);
  berubah = c1 != relayC1Nyala || c2 != relayC2Nyala;
  relayC1Nyala = c1;
  relayC2Nyala = c2;
  portEXIT_CRITICAL(&relayMux);

  if (berubah) {
    Serial.printf("[RELAY] Cabang 1: %s | Cabang 2: %s\n",
                  c1 ? "BUKA" : "TUTUP", c2 ? "BUKA" : "TUTUP");
  }
}

void taskFailSafe(void *) {
  for (;;) {
    if (fungsiLokalSiap &&
        (millis() - waktuKontrolTerakhir) > TIMEOUT_FAILSAFE) {
      aturRelay(false, false);
    }
    vTaskDelay(pdMS_TO_TICKS(100));
  }
}

// ---------------------------------------------------------------------
// 5. CALLBACK ESP-NOW
//    (Parameter pertama callback kirim tidak dipakai, jadi aman
//     untuk Arduino-ESP32 versi 2.x maupun 3.x)
// ---------------------------------------------------------------------
void saatDataDiterima(const esp_now_recv_info_t *, const uint8_t *data, int len) {
  if (len != sizeof(paket_sensor_t)) return;

  paket_sensor_t p;
  memcpy(&p, data, sizeof(p));

  if (p.sumber == 2) {
    kelembaban = p.kelembabanTanah;
    adaDataTanah = true;
    waktuSlave2 = millis();
  }
}

void saatDataDikirim(const void *info, esp_now_send_status_t status) {
  // sengaja kosong; status bisa dilihat di Serial lewat ringkasan di bawah
}

// ---------------------------------------------------------------------
// 6. FUNGSI BANTU
// ---------------------------------------------------------------------
bool masterOnline() { return fungsiLokalSiap; }
bool slave2Online() { return waktuSlave2 != 0 && (millis() - waktuSlave2) < TIMEOUT_SLAVE2; }

void bacaFlowMeter(unsigned long sekarang) {
  unsigned long selang = sekarang - waktuBacaFlow;
  if (selang < 1000) return;

  noInterrupts();
  unsigned int hitung1 = pulseCount1;
  unsigned int hitung2 = pulseCount2;
  pulseCount1 = 0;
  pulseCount2 = 0;
  interrupts();

  float detik = selang / 1000.0;
  debit1 = (hitung1 / detik) / KONSTANTA_FLOW;
  debit2 = (hitung2 / detik) / KONSTANTA_FLOW;
  waktuBacaFlow = sekarang;
}

bool formatJamValid(const String &jam) {
  if (jam.length() != 5 || jam.charAt(2) != ':') return false;
  for (int i = 0; i < 5; i++) {
    if (i != 2 && !isDigit(jam.charAt(i))) return false;
  }
  int jamAngka = jam.substring(0, 2).toInt();
  int menitAngka = jam.substring(3, 5).toInt();
  return jamAngka <= 23 && menitAngka <= 59;
}

// Cek apakah jam sekarang berada dalam jadwal "HH:MM" - "HH:MM"
bool dalamJadwal(const String &mulai, const String &selesai) {
  if (!formatJamValid(mulai) || !formatJamValid(selesai)) return false;
  struct tm t;
  if (!getLocalTime(&t, 10)) return false;                        // jam belum sinkron
  if (t.tm_year < 120) return false;                              // tahun < 2020 = jam belum valid
  int sekarang = t.tm_hour * 60 + t.tm_min;
  int m = mulai.substring(0, 2).toInt() * 60 + mulai.substring(3, 5).toInt();
  int s = selesai.substring(0, 2).toInt() * 60 + selesai.substring(3, 5).toInt();
  if (m == s) return false;
  if (m < s) return (sekarang >= m && sekarang < s);
  return (sekarang >= m || sekarang < s);                         // jadwal lewat tengah malam
}

// ---------------------------------------------------------------------
// 7. BACA PENGATURAN DARI FIREBASE
// ---------------------------------------------------------------------
bool bacaPengaturan() {
  if (!Firebase.RTDB.getJSON(&fbdo, "/smart_farming/pengaturan_mode")) {
    Serial.print("⚠️ Gagal baca pengaturan: "); Serial.println(fbdo.errorReason());
    return false;
  }
  FirebaseJson &j = fbdo.jsonObject();
  FirebaseJsonData d;

  j.get(d, "mode_aktif");
  if (!d.success) return false;
  String modeBaru = d.stringValue;
  if (modeBaru == "auto") modeBaru = "otomatis";  // kompatibel dengan firmware sebelumnya
  if (modeBaru != "manual" && modeBaru != "otomatis" && modeBaru != "jadwal") return false;

  int batasBaru = batasKering;
  j.get(d, "batas_tanah_kering");
  if (d.success) batasBaru = d.intValue;
  if (batasBaru < 1 || batasBaru > 90) return false;

  int batasBasahBaru = min(batasBaru + HISTERESIS, 100);
  j.get(d, "batas_tanah_basah");
  if (d.success) batasBasahBaru = d.intValue;
  if (batasBasahBaru <= batasBaru || batasBasahBaru > 100) return false;

  String mulaiBaru[3];
  String selesaiBaru[3];

  for (int i = 0; i < 3; i++) {
    String dasar = "jadwal_" + String(i + 1);
    j.get(d, dasar + "/mulai");
    mulaiBaru[i] = d.success ? d.stringValue : "";
    j.get(d, dasar + "/selesai");
    selesaiBaru[i] = d.success ? d.stringValue : "";
    if (modeBaru == "jadwal") {
      if ((mulaiBaru[i].length() == 0) != (selesaiBaru[i].length() == 0)) return false;
      if (mulaiBaru[i].length() > 0 &&
          (!formatJamValid(mulaiBaru[i]) || !formatJamValid(selesaiBaru[i]) ||
           mulaiBaru[i] == selesaiBaru[i])) return false;
    }
  }
  if (modeBaru == "jadwal" && mulaiBaru[0].length() == 0 &&
      mulaiBaru[1].length() == 0 && mulaiBaru[2].length() == 0) return false;

  // Tombol manual hanya dibaca saat mode manual (hemat kuota & waktu)
  bool kontrolBaru[2] = {false, false};
  if (modeBaru == "manual") {
    if (!Firebase.RTDB.getJSON(&fbdo, "/smart_farming/kontrol_katup")) {
      Serial.print("⚠️ Gagal baca kontrol katup: "); Serial.println(fbdo.errorReason());
      return false;
    }
    FirebaseJson &k = fbdo.jsonObject();
    k.get(d, "katup_cabang_1"); kontrolBaru[0] = d.success && d.boolValue;
    k.get(d, "katup_cabang_2"); kontrolBaru[1] = d.success && d.boolValue;
  }

  modeAktif = modeBaru;
  batasKering = batasBaru;
  batasBasah = batasBasahBaru;
  for (int i = 0; i < 3; i++) {
    jadwalMulai[i] = mulaiBaru[i];
    jadwalSelesai[i] = selesaiBaru[i];
  }
  for (int i = 0; i < 2; i++) {
    katupManual[i] = kontrolBaru[i];
  }
  waktuBacaOK = millis();
  pengaturanValid = true;
  return true;
}

// ---------------------------------------------------------------------
// 8. KEPUTUSAN: relay mana yang harus ON?
//    Kedua cabang menyala bersama pada mode otomatis & jadwal
// ---------------------------------------------------------------------
void tentukanKatup(bool &c1, bool &c2) {
  c1 = c2 = false;
  unsigned long sekarang = millis();

  if (!pengaturanValid || (sekarang - waktuBacaOK) >= TIMEOUT_FIREBASE) {
    sedangSiramAuto = false;
    dalamIstirahat = false;
    return;
  }

  // Reset status otomatis jika mode berubah
  if (modeAktif != modeSebelumnya) {
    sedangSiramAuto = false;
    dalamIstirahat = false;
    modeSebelumnya = modeAktif;
    Serial.print("Mode sekarang: "); Serial.println(modeAktif);
  }

  if (modeAktif == "otomatis") {
    bool tanahSegar = adaDataTanah && slave2Online();

    if (dalamIstirahat && (sekarang - mulaiIstirahat) >= ISTIRAHAT_MS) dalamIstirahat = false;

    if (!tanahSegar) {
      sedangSiramAuto = false;                       // sensor mati -> jangan menyiram buta
    } else {
      if (sedangSiramAuto) {
        if (kelembaban >= batasBasah) {
          sedangSiramAuto = false;                   // sudah cukup basah
        } else if ((sekarang - mulaiSiramAuto) > MAKS_SIRAM_MS) {
          sedangSiramAuto = false;                   // terlalu lama -> istirahat
          dalamIstirahat = true;
          mulaiIstirahat = sekarang;
          Serial.println("⚠️ Batas waktu siram tercapai, istirahat dulu");
        }
      } else if (!dalamIstirahat && kelembaban <= batasKering) {
        sedangSiramAuto = true;
        mulaiSiramAuto = sekarang;
      }
    }
    c1 = c2 = sedangSiramAuto;

  } else if (modeAktif == "jadwal") {
    bool aktif = false;
    for (int i = 0; i < 3; i++) {
      if (dalamJadwal(jadwalMulai[i], jadwalSelesai[i])) aktif = true;
    }
    c1 = c2 = aktif;

  } else if (modeAktif == "manual") {
    // Jika lama tidak bisa membaca Firebase, tutup demi keamanan
    if ((sekarang - waktuBacaOK) < TIMEOUT_FIREBASE) {
      c1 = katupManual[0];
      c2 = katupManual[1];
    }
  }
  // mode tidak dikenal -> semua tetap false (aman)
}

// ---------------------------------------------------------------------
// 9. SETUP
// ---------------------------------------------------------------------
void setup() {
  Serial.begin(115200);
  delay(500);

  digitalWrite(RELAY_CABANG_1, CABANG_OFF);
  digitalWrite(RELAY_CABANG_2, CABANG_OFF);
  pinMode(RELAY_CABANG_1, OUTPUT);
  pinMode(RELAY_CABANG_2, OUTPUT);
  pinMode(PIN_FLOW_1, INPUT_PULLUP);
  pinMode(PIN_FLOW_2, INPUT_PULLUP);
  attachInterrupt(digitalPinToInterrupt(PIN_FLOW_1), hitungPulsa1, FALLING);
  attachInterrupt(digitalPinToInterrupt(PIN_FLOW_2), hitungPulsa2, FALLING);

  waktuKontrolTerakhir = millis();
  if (xTaskCreatePinnedToCore(taskFailSafe, "relayFailSafe", 2048, NULL, 1, NULL, 1) != pdPASS) {
    Serial.println("❌ Task fail-safe gagal dibuat; relay tetap ditutup");
    while (true) {
      digitalWrite(RELAY_CABANG_1, CABANG_OFF);
      digitalWrite(RELAY_CABANG_2, CABANG_OFF);
      delay(1000);
    }
  }
  fungsiLokalSiap = true;

  WiFi.mode(WIFI_STA);
  Serial.print("\nMAC Master gabungan: "); Serial.println(WiFi.macAddress());

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  Serial.print("Menyambung WiFi");
  unsigned long mulai = millis();
  while (WiFi.status() != WL_CONNECTED) {
    Serial.print(".");
    delay(300);
    if (millis() - mulai > 30000) { Serial.println("\nGagal, restart..."); ESP.restart(); }
  }
  Serial.println("\n✅ WiFi terhubung");
  Serial.print("=> CHANNEL WIFI ROUTER: "); Serial.println(WiFi.channel());
  WiFi.setSleep(false);

  // Jam internet (dibutuhkan untuk mode jadwal)
  configTime(GMT_OFFSET_DETIK, 0, "pool.ntp.org", "time.google.com");

  // Firebase (login dengan akun alat)
  config.api_key = FIREBASE_API_KEY;
  config.database_url = FIREBASE_DATABASE_URL;
  auth.user.email = USER_EMAIL;
  auth.user.password = USER_PASSWORD;
  config.token_status_callback = tokenStatusCallback;
  fbdo.setBSSLBufferSize(4096, 1024);
  Firebase.reconnectWiFi(true);
  Firebase.begin(&config, &auth);

  // ESP-NOW
  if (esp_now_init() != ESP_OK) {
    Serial.println("❌ ESP-NOW gagal");
    return;
  }
  esp_now_register_recv_cb(saatDataDiterima);
  esp_now_register_send_cb((esp_now_send_cb_t)saatDataDikirim);

  Serial.println("✅ Master siap");
}

// ---------------------------------------------------------------------
// 10. LOOP
// ---------------------------------------------------------------------
void loop() {
  unsigned long sekarang = millis();
  bacaFlowMeter(sekarang);

  // ---- A. KONTROL (tiap 3 detik) ----
  if (sekarang - waktuKontrol >= INTERVAL_KONTROL) {
    waktuKontrol = sekarang;

    if (Firebase.ready()) bacaPengaturan();

    bool c1, c2;
    tentukanKatup(c1, c2);
    waktuKontrolTerakhir = millis();
    aturRelay(c1, c2);

    // Saat mode otomatis/jadwal, cerminkan status katup ke dashboard
    if (Firebase.ready() && modeAktif != "manual") {
      FirebaseJson k;
      k.set("katup_cabang_1", c1);
      k.set("katup_cabang_2", c2);
      k.set("katup_pusat", c1 || c2);
      if (!Firebase.RTDB.updateNode(&fbdo, "/smart_farming/kontrol_katup", &k)) {
        Serial.print("⚠️ Gagal memperbarui status katup: "); Serial.println(fbdo.errorReason());
      }
    }

    Serial.printf("[%s] Tanah: %.0f%% (%s) | Debit A: %.1f B: %.1f | Master %s | Katup A:%d B:%d\n",
                  modeAktif.c_str(), (float)kelembaban, slave2Online() ? "online" : "OFFLINE",
                  (float)debit1, (float)debit2, masterOnline() ? "online" : "OFFLINE", c1, c2);
  }

  // ---- B. KIRIM DATA MONITORING KE FIREBASE (tiap 5 detik) ----
  if (sekarang - waktuMonitoring >= INTERVAL_MONITORING) {
    waktuMonitoring = sekarang;

    if (Firebase.ready()) {
      FirebaseJson m;
      if (adaDataTanah) m.set("kelembaban_tanah", (float)kelembaban);
      m.set("debit_cabang_1", masterOnline() ? (float)debit1 : 0.0f);
      m.set("debit_cabang_2", masterOnline() ? (float)debit2 : 0.0f);
      m.set("master_online", masterOnline());
      m.set("slave1_online", masterOnline());  // alias untuk dashboard versi lama
      m.set("slave2_online", slave2Online());
      m.set("last_update/.sv", "timestamp");     // cap waktu dari server Firebase
      if (!Firebase.RTDB.updateNode(&fbdo, "/Monitoring", &m)) {
        Serial.print("⚠️ Gagal kirim monitoring: "); Serial.println(fbdo.errorReason());
      }
    }
  }
}
