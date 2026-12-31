# Garden Monitor

Dashboard Laravel dan Filament untuk memantau sistem penyiraman kebun berbasis ESP32, ESP-NOW, dan Firebase Realtime Database.

## Fitur

- Pemantauan kelembapan tanah HD-38, debit dua flowmeter, status Master/Slave 2, dan keadaan valve.
- Grafik riwayat kelembapan dari 24 jam terakhir.
- Kontrol manual Valve Cabang 1, Valve Cabang 2, dan tutup semua valve.
- Mode Otomatis berdasarkan batas kelembapan kering/basah.
- Mode Jadwal hingga tiga rentang waktu harian; kedua cabang berjalan bersama.
- Sinkronisasi pengaturan serta perintah dengan firmware melalui Firebase.

## Menjalankan dashboard

Persyaratan: PHP 8.3+, Composer, Node.js, dan database Laravel (SQLite merupakan konfigurasi contoh).

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Buka `/admin` dan masuk menggunakan akun admin Laravel.

### Konfigurasi Firebase Laravel

Laravel menggunakan Firebase Admin SDK, bukan akun Firebase yang ditanam pada firmware:

1. Buat service account untuk aplikasi server melalui Firebase Console.
2. Simpan file JSON secara lokal di luar Git, misalnya `storage/app/firebase/service-account.json`.
3. Atur `FIREBASE_CREDENTIALS` ke path absolut file tersebut dan `FIREBASE_DATABASE_URL` ke URL Realtime Database pada `.env`.
4. Jangan menaruh service account JSON di `public/`, jangan commit file tersebut, dan batasi hak akses service account sesuai kebutuhan.

`.env.example` hanya menyediakan nama variabel; isi konfigurasi lokal tidak disalin ke repository.

## Firmware IoT

Sketch Master dan Slave 2, kontrak Firebase, cara upload, serta panduan kalibrasi tersedia di [firmware/README.md](firmware/README.md). File rahasia lokal `firmware/master/secrets.h` dan `firmware/slave2/secrets.h` harus dibuat dari template masing-masing dan tidak boleh dimasukkan ke Git.

## Alur data

```text
HD-38 --ESP-NOW--> Master ESP32 --Firebase--> Laravel/Filament
                       ^                         |
                       +------ perintah/settings-+
```

Master menulis telemetry ke `Monitoring`. Dashboard membaca node tersebut, kemudian menyimpan setelan pada `smart_farming/pengaturan_mode` dan kontrol valve pada `smart_farming/kontrol_katup`. Format field firmware dijelaskan lengkap di dokumentasi firmware.
