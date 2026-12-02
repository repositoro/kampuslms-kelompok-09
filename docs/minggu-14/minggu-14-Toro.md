## Soal ##

1. Jalankan `php artisan test`, catat jumlah test dan hasilnya.
2. Buat satu test sengaja gagal dan lihat berkas/baris yang ditunjukkan.
3. Telusuri satu exception lama di `storage/logs/laravel.log` hingga baris pertama di `app/`.
4. Pasang `DB::listen()` dan amati query halaman rekap nilai.

## Jawab ##

1. `php artisan test` menghasilkan **112 test: 101 passed, 11 failed, 621 assertions**. Kegagalan yang sudah ada berasal dari `ParseError` di `StoreSubmissionRequest.php:56`.

2. Saya menambahkan sementara satu test dengan assertion yang sengaja salah, menjalankannya, lalu menghapus file latihan itu. Output menunjukkan:

   ```text
   Failed asserting that two strings are identical.
   at tests\Feature\ReadExerciseIntentionalFailureTest.php:11
   ```

   Jadi PHPUnit menandai test dan baris assertion yang gagal. File sementara sudah dibersihkan. Test suite yang ada juga menunjukkan ParseError pada `app/Http/Requests/StoreSubmissionRequest.php:56`, sehingga beberapa request menjadi 500.

3. `storage/logs/laravel.log` memiliki **131 entri**. Entri test error terbaru yang relevan tercatat pada 1 Desember 2026 pukul 21:15:58; jenisnya `ParseError`, dan frame pertama dalam kode aplikasi adalah `/app/Http/Requests/StoreSubmissionRequest.php:56`.

4. Listener `DB::listen()` sementara menangkap **7 query** untuk halaman rekap nilai pada fixture in-memory satu nilai. Ringkasannya: lookup course, count pagination, query grade, lalu eager-load submission, user, dan assignment, serta hitung notifikasi belum dibaca. Tidak tampak query relasi berulang per baris pada fixture tersebut. `PerformanceBudgetTest` juga mengukur 7 query dengan 20 nilai. Listener dan fixture latihan hanya dipakai di test sementara; tidak ditinggalkan di `AppServiceProvider`.
