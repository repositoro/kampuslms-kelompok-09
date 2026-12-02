## Soal ##

1. Jalankan `php artisan install:api`. Baca perubahan yang terjadi di `bootstrap/app.php`.
2. Buat endpoint sederhana `GET /api/v1/courses`.
3. Bandingkan dengan `CourseController` versi web: apa yang sama dan berbeda?
4. Panggil endpoint API tanpa header `Accept: application/json`, lalu dengan header itu. Catat bedanya.
5. Jalankan `php artisan route:list --path=api` dan cocokkan dengan kontrak spesifikasi.

## Jawab ##

1. Saya tidak menjalankan ulang `install:api` karena dukungan API sudah terpasang dan menjalankan generator dapat mengubah proyek. Buktinya `bootstrap/app.php` sudah mendaftarkan `routes/api.php`, ada route prefix `api/v1`, serta migration Sanctum untuk `personal_access_tokens`.

2. Endpoint yang diminta sudah ada: `GET /api/v1/courses`, ditangani `Api\V1\CourseController@index` dan mengembalikan `CourseResource::collection(...)`.

3. Keduanya membaca `Course` dan membatasi daftar menurut role. Web memakai session auth, eager load `lecturer`, pagination, dan mengembalikan HTML view. API memakai token Sanctum, eager load `lecturer`, menghitung jumlah materi/tugas, pagination, serta mengembalikan JSON Resource.

4. Untuk URL `api/*`, `bootstrap/app.php` memaksa exception dirender sebagai JSON. Karena itu request tanpa `Accept` tetap menerima error JSON; dengan `Accept: application/json` formatnya juga JSON. Kontrak API tetap meminta header tersebut. Respons sukses untuk endpoint API berupa JSON; pengujian request langsung dengan token belum dilakukan.

5. `php artisan route:list --path=api` menampilkan **29 route**. Daftarnya cocok dengan `docs/api.md`: base `/api/v1`, login, profil, course, material, assignment, submission, download, dan grade. Collection memakai resource JSON dan pagination; dokumen kontrak juga mensyaratkan Bearer Token serta header `Accept: application/json`.
