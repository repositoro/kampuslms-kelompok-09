## Soal ##

1. Temukan file fisiknya. Apa path lengkapnya?
2. Bandingkan `file_path` di database dengan lokasi file fisik.
3. Coba akses file itu langsung lewat browser. Berhasil atau tidak? Mengapa?
4. Bandingkan disk `local` dan `public` pada `config/filesystems.php`.
5. Jalankan `php artisan storage:link`. Apa yang dibuatnya dan mengapa materi tidak boleh disimpan di sana?

## Jawab ##

1. Database lokal saat diperiksa memiliki **0 record materi** dan **0 submission**, jadi belum ada file unggahan aktual yang path-nya bisa dicatat. Dari implementasi, file materi disimpan relatif di `materials/{course_id}/{nama-acak}`; disk `local` berakar di `storage/app/private`, sehingga lokasi fisiknya berada di `storage/app/private/materials/{course_id}/{nama-acak}`.

2. Tidak ada baris `file_path` aktual untuk dibandingkan karena tabel `materials` kosong. Controller menyimpan path relatif tadi pada `file_path`, sedangkan `original_name` menyimpan nama asli file.

3. URL file langsung tidak tersedia sebagai static asset pada disk privat. Akses unduh melewati route controller yang menjalankan `Gate::authorize()` dan `Storage::disk('local')->download()`. Saya tidak mencoba URL produksi atau membuat unggahan hanya untuk demonstrasi.

4. Disk `local` memakai root `storage/app/private`, `serve=true`, dan tidak punya URL publik. Disk `public` memakai root `storage/app/public`, URL `/storage`, serta visibility `public`.

5. `php artisan storage:link` membuat symbolic link `public/storage` menuju `storage/app/public`. Materi privat tidak boleh ditempatkan di sana sebab link itu membuat konten disk public dapat dilayani sebagai URL tanpa melewati pemeriksaan Policy.
