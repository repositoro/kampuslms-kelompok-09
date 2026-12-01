## Soal ##

1. Temukan konfigurasi Nginx dan document root.
2. Jalankan `php artisan about` di server dan bandingkan dengan lokal.
3. Jalankan `supervisorctl status`; berapa worker yang berjalan?
4. Baca entri terbaru di `storage/logs/laravel.log`.
5. Jalankan tiga perintah `curl -I` dari checklist dan catat hasilnya.
6. Buka aplikasi dari HP dan catat apakah ada tampilan yang rusak.

## Jawab ##

1. Deployment publik tercatat berjalan di Railway; akses ke konfigurasi Railway tidak tersedia dari workspace, sehingga tidak ada konfigurasi Nginx/document root production yang bisa dibaca. Deployment VPS alternatif di `deploy.sh` memakai Caddy reverse proxy ke app container port 8080, bukan Nginx. Catatan Laragon lokal menunjukkan Apache dan URL proyek berakhir di `lms-team-9/public`.

2. `php artisan about` lokal menghasilkan: Laravel 12.69.3, PHP 8.4.25, environment `local`, debug `ENABLED`, URL `lms-team-9.test`, timezone `Asia/Jakarta`, locale `en`, database SQLite, cache/database queue/database session. Nilai server Railway tidak bisa dibandingkan tanpa akses console/config service.

3. `supervisorctl status` tidak berlaku untuk Railway yang tercatat aktif dan tidak dijalankan. Untuk prosedur VPS alternatif, `deploy.sh` membuat satu container `kampuslms-queue`, tetapi status worker production tidak tersedia. Catatan deployment secara eksplisit menyebut container queue, bukan Supervisor.

4. File log lokal memiliki **131 entri**. Entri error terbaru yang relevan berasal dari test pada 1 Desember: `ParseError`, dengan frame pertama di `/app/Http/Requests/StoreSubmissionRequest.php:56`. Ini log lokal, bukan log Railway.

5. Catatan `docs/deployment.md` merekam **404** untuk `storage/logs/laravel.log` dan file dot `.gitignore` di storage publik, serta **301** untuk HTTP lokal yang dialihkan ke HTTPS. Percobaan HEAD ke tiga path checklist pada alias lokal `kampuslms.test` di sesi ini gagal dengan curl code **000** karena hostname tidak dapat di-resolve. Jadi hasil aktual `/.env` dan `composer.json` belum terverifikasi; kode 000 bukan bukti bahwa file terlindungi.

6. Tampilan aplikasi di HP belum diuji. Perlu dibuka pada perangkat/viewport mobile untuk memastikan tabel dan navigasi tidak overflow.
