# Firmware Smart Farming

Firmware berada di `master/master.ino` dan `slave2/slave2.ino`.

## Arsitektur

- Master ESP32 membaca dua flowmeter dan mengendalikan dua relay valve.
- Slave 2 membaca sensor resistive soil moisture HD-38 melalui ADC GPIO 34.
- Slave 2 mengirim kelembapan ke Master melalui ESP-NOW setiap 2 detik.
- Master terhubung ke Wi-Fi router dan Firebase Realtime Database, mengirim telemetry setiap 5 detik, dan membaca kontrol/pengaturan setiap 3 detik.
- Kedua cabang valve berjalan bersama pada mode Otomatis dan Jadwal. Mode Manual mengendalikan valve secara terpisah dari dashboard.

## Kontrak Firebase

Master mengirim telemetry ke `Monitoring`:

| Field | Isi |
| --- | --- |
| `kelembaban_tanah` | Kelembapan HD-38, 0-100% |
| `debit_cabang_1`, `debit_cabang_2` | Debit flowmeter dalam L/menit |
| `master_online`, `slave2_online` | Status perangkat |
| `last_update` | Server timestamp Firebase |

Dashboard menulis pengaturan ke `smart_farming/pengaturan_mode`:

```json
{
  "mode_aktif": "manual",
  "batas_tanah_kering": 45,
  "batas_tanah_basah": 70,
  "jadwal_1": { "mulai": "06:00", "selesai": "06:15" },
  "jadwal_2": { "mulai": "", "selesai": "" },
  "jadwal_3": { "mulai": "", "selesai": "" }
}
```

Nilai `mode_aktif` yang didukung adalah `manual`, `otomatis` (firmware juga menerima alias `auto`), dan `jadwal`. Pada mode Otomatis, kedua valve mulai menyala saat kelembapan `<= batas_tanah_kering` dan tetap menyala sampai kelembapan `>= batas_tanah_basah`; nilai batas basah harus lebih besar untuk membentuk histeresis. Waktu jadwal memakai format 24 jam `HH:MM`; jadwal yang melewati tengah malam didukung. Pada mode Jadwal, kedua valve menyala bersama pada jendela jadwal yang aktif.

Kontrol manual dan status valve ada di `smart_farming/kontrol_katup`:

```json
{
  "katup_cabang_1": false,
  "katup_cabang_2": false,
  "katup_pusat": false
}
```

## Menyiapkan dan mengunggah

1. Pasang Arduino ESP32 core dan library **Firebase Arduino Client Library for ESP8266 and ESP32**.
2. Salin `master/secrets.example.h` menjadi `master/secrets.h`; isi Wi-Fi, Firebase Web API key, URL Realtime Database, serta akun Firebase khusus perangkat.
3. Salin `slave2/secrets.example.h` menjadi `slave2/secrets.h`; isi SSID router yang sama. Template memakai channel `3` sesuai router saat ini. Jika channel router berubah, ubah nilainya atau gunakan `0` agar Slave mencari channel secara otomatis.
4. Aktifkan Email/Password sign-in untuk akun perangkat di Firebase Authentication. Gabungkan aturan dari `database.rules.example.json` ke rules RTDB dan ganti email contoh dengan email akun perangkat. Aturan ini hanya memberi akses pada node yang dipakai firmware; jangan membuka seluruh database untuk publik atau menimpa rules proyek lain tanpa memeriksanya.
5. Upload `slave2/slave2.ino` ke Slave 2, lalu upload `master/master.ino` ke Master.
6. Buka Serial Monitor pada 115200 baud. Pastikan Master mencetak channel router dan Slave 2 mengirim data pada channel yang sama.
7. Kalibrasi `NILAI_KERING` dan `NILAI_BASAH` di sketch Slave 2 dari bacaan ADC aktual pada sensor di tanah. Nilai awal saat ini memakai ADC 4095 = 0% dan ADC 2682 = 75% (batas 100% dihitung linier menjadi sekitar 2211); konversi mempertahankan nilai pecahan dan Serial Monitor menampilkan satu angka desimal. Validasi di tanah dan kondisi sensor yang sama karena hasil HD-38 dipengaruhi media, posisi, dan catu daya. Setpoint kering/basah dashboard tetap terpisah untuk mengatur histeresis, bukan untuk mengonversi ADC.
8. Di dashboard, simpan pengaturan setidaknya sekali agar node mode dan threshold tersedia di Firebase. Uji telemetry, lalu uji kontrol valve manual dengan sumber air aman sebelum mencoba AUTO/Jadwal.

Periksa pin relay, polaritas relay aktif-LOW, sumber daya, common ground, dan kalibrasi `KONSTANTA_FLOW` sesuai flowmeter fisik sebelum menyalakan pompa. Firmware menutup valve saat pengaturan Firebase kedaluwarsa atau sensor Slave 2 hilang pada mode Otomatis.

## Keamanan kredensial

`secrets.h` bersifat lokal dan diabaikan Git. Jangan commit, kirim, atau menaruh kredensial nyata di file `secrets.example.h`. Akun Firebase pada perangkat berbeda dari service account JSON yang dipakai Laravel; simpan service account hanya di server dan di luar repository.
