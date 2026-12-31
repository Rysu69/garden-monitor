// =====================================================================
//  SLAVE 2  -  Sensor kelembapan tanah (di ladang)
//  - Membaca sensor resistive soil moisture
//  - Mengirim persentase kelembapan ke Master tiap 2 detik via ESP-NOW
// =====================================================================
#include <esp_now.h>
#include <WiFi.h>
#include <esp_wifi.h>
#include "secrets.h"

// ---------------------------------------------------------------------
// 1. PENGATURAN
// ---------------------------------------------------------------------
// ESP_NOW_CHANNEL=0 akan mencari channel router berdasarkan WIFI_SSID.
// Jika router menggunakan SSID tersembunyi, isi channel router di secrets.h.

// ESP-NOW broadcast agar tidak perlu mengisi MAC Master gabungan.
uint8_t alamatBroadcast[] = {0xFF, 0xFF, 0xFF, 0xFF, 0xFF, 0xFF};

// Pin sensor (harus pin ADC1: 32-39, karena ADC2 tidak bisa dipakai saat WiFi aktif)
const int PIN_SENSOR = 34;

// OPSIONAL: sensor resistif cepat berkarat jika dialiri listrik terus.
// Jika VCC sensor disambung ke GPIO 27 (bukan ke 3.3V), ubah menjadi 1.
#define PAKAI_PIN_DAYA 0
const int PIN_DAYA_SENSOR = 27;

// Kalibrasi awal: ADC 4095 = 0%, sedangkan ADC 2682 = 75%.
// Batas 100% diekstrapolasi secara linier; sesuaikan dari uji tanah aktual.
const int NILAI_KERING = 4095;
const int NILAI_BASAH  = 2211;

const unsigned long INTERVAL_KIRIM = 2000;

// ---------------------------------------------------------------------
// 2. STRUKTUR DATA (HARUS SAMA DENGAN MASTER)
// ---------------------------------------------------------------------
typedef struct paket_sensor_t {
  uint8_t sumber;
  float kelembabanTanah;
  float debitCabang1;
  float debitCabang2;
} paket_sensor_t;
paket_sensor_t dataKirim;

volatile int gagalBeruntun = 0;
uint8_t channelSaatIni = 11;
unsigned long waktuKirim = 0;

// ---------------------------------------------------------------------
// 3. CALLBACK & CHANNEL
// ---------------------------------------------------------------------
void saatDataDikirim(const void *info, esp_now_send_status_t status) {
  if (status == ESP_NOW_SEND_SUCCESS) gagalBeruntun = 0;
  else gagalBeruntun = gagalBeruntun + 1;
  Serial.print("Kirim ke Master: ");
  Serial.println(status == ESP_NOW_SEND_SUCCESS ? "Sukses" : "Gagal");
}

uint8_t cariChannel() {
  if (ESP_NOW_CHANNEL > 0) return ESP_NOW_CHANNEL;
  for (int percobaan = 0; percobaan < 3; percobaan++) {
    int n = WiFi.scanNetworks();
    for (int i = 0; i < n; i++) {
      if (WiFi.SSID(i) == WIFI_SSID) {
        uint8_t ch = WiFi.channel(i);
        WiFi.scanDelete();
        Serial.printf("✅ Router ditemukan di channel %d\n", ch);
        return ch;
      }
    }
    WiFi.scanDelete();
    delay(500);
  }
  Serial.println("⚠️ Router tidak terlihat");
  return 0;
}

// ---------------------------------------------------------------------
// 4. BACA SENSOR (rata-rata 10x agar stabil)
// ---------------------------------------------------------------------
float bacaKelembaban(int &adcMentah) {
#if PAKAI_PIN_DAYA
  digitalWrite(PIN_DAYA_SENSOR, HIGH);
  delay(100);
#endif
  long total = 0;
  for (int i = 0; i < 10; i++) {
    total += analogRead(PIN_SENSOR);
    delay(10);
  }
#if PAKAI_PIN_DAYA
  digitalWrite(PIN_DAYA_SENSOR, LOW);
#endif
  adcMentah = total / 10;
  float persen = 100.0f * (adcMentah - NILAI_KERING) / (NILAI_BASAH - NILAI_KERING);
  return constrain(persen, 0.0f, 100.0f);
}

// ---------------------------------------------------------------------
// 5. SETUP & LOOP
// ---------------------------------------------------------------------
void setup() {
  Serial.begin(115200);
  pinMode(PIN_SENSOR, INPUT);
#if PAKAI_PIN_DAYA
  pinMode(PIN_DAYA_SENSOR, OUTPUT);
  digitalWrite(PIN_DAYA_SENSOR, LOW);
#endif

  WiFi.mode(WIFI_STA);
  Serial.print("MAC Slave 2: "); Serial.println(WiFi.macAddress());
  channelSaatIni = cariChannel();
  while (channelSaatIni == 0) {
    Serial.println("Menunggu router agar channel ESP-NOW cocok dengan Master...");
    delay(3000);
    channelSaatIni = cariChannel();
  }
  esp_wifi_set_channel(channelSaatIni, WIFI_SECOND_CHAN_NONE);
  Serial.printf("Channel ESP-NOW Slave 2: %u\n", channelSaatIni);

  if (esp_now_init() != ESP_OK) {
    Serial.println("Error inisialisasi ESP-NOW");
    return;
  }
  esp_now_register_send_cb((esp_now_send_cb_t)saatDataDikirim);

  esp_now_peer_info_t peerInfo = {};
  memcpy(peerInfo.peer_addr, alamatBroadcast, 6);
  peerInfo.channel = 0;
  peerInfo.encrypt = false;
  if (esp_now_add_peer(&peerInfo) != ESP_OK) {
    Serial.println("Gagal mendaftarkan alamat broadcast sebagai peer");
  }
}

void loop() {
  unsigned long sekarang = millis();

  if (sekarang - waktuKirim >= INTERVAL_KIRIM) {
    waktuKirim = sekarang;

    int adc;
    float persen = bacaKelembaban(adc);

    dataKirim.sumber = 2;
    dataKirim.kelembabanTanah = persen;
    dataKirim.debitCabang1 = 0.0;
    dataKirim.debitCabang2 = 0.0;

    esp_now_send(alamatBroadcast, (uint8_t *)&dataKirim, sizeof(dataKirim));
    Serial.printf("ADC mentah: %d | Kelembapan: %.1f%%\n", adc, persen);
  }

  // Kirim gagal terus -> kemungkinan channel router berubah, cari ulang
  if (gagalBeruntun >= 5) {
    gagalBeruntun = 0;
    Serial.println("Pengiriman gagal terus, cari channel ulang...");
    uint8_t channelBaru = cariChannel();
    if (channelBaru > 0) {
      channelSaatIni = channelBaru;
      esp_wifi_set_channel(channelSaatIni, WIFI_SECOND_CHAN_NONE);
    }
  }
}
