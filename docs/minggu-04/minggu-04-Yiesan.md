## Soal ##

1. Method apa yang menerima request? Di controller mana?
2. Di titik mana persisnya validasi terjadi — sebelum atau sesudah baris pertama method controller?
3. Ke mana Laravel me-redirect setelah gagal? Siapa yang menentukan tujuannya?
4. Dari mana `@error('sks')` mengambil pesannya?
5. Dari mana `old('sks')` mengambil nilainya? Berapa lama nilai itu bertahan?
6. Buka DevTools → Application → Cookies. Temukan cookie session Laravel. Catat namanya.

## Jawab ##

1. Form dikirim dengan `POST /courses` dan diterima `CourseController@store`.

2. Laravel memvalidasi `StoreCourseRequest` sebelum baris pertama `CourseController@store` dijalankan. Aturan `sks` saat ini adalah integer 1–255, jadi nilai contoh `99` justru lolos. Untuk memicu validasi gagal pada aplikasi ini, gunakan `sks=0` atau `lecturer_id` yang bukan dosen yang ada.

3. Jika validasi gagal, Laravel menangani `ValidationException` dan mengarahkan kembali ke URL sebelumnya (berdasarkan URL referer/riwayat request). Redirect ini ditentukan oleh exception handler dan redirector Laravel, bukan oleh method `store`. Laravel juga mem-flash error dan input lama ke session agar tersedia setelah redirect.

4. Directive `@error('sks')` membaca pesan untuk key `sks` dari error bag `$errors` yang dibagikan ke view setelah redirect.

5. `old('sks')` membaca input lama yang disimpan sementara sebagai flash data di session. Nilai itu tersedia pada request setelah redirect untuk mengisi ulang form, bukan disimpan permanen.

6. Perintah baca konfigurasi lokal `php artisan tinker --execute="echo config('session.cookie');"` menghasilkan **`laravel-session`**. DevTools tetap perlu dipakai untuk memastikan cookie itu benar-benar diterima browser; nilai cookie (session ID) seharusnya berubah setelah autentikasi.
## Soal ##

1. Method apa yang menerima request? Di controller mana?
2. Di titik mana persisnya validasi terjadi — sebelum atau sesudah baris pertama method controller?
3. Ke mana Laravel me-redirect setelah gagal? Siapa yang menentukan tujuannya?
4. Dari mana `@error('sks')` mengambil pesannya?
5. Dari mana `old('sks')` mengambil nilainya? Berapa lama nilai itu bertahan?
6. Buka DevTools → Application → Cookies. Temukan cookie session Laravel. Catat namanya.

## Jawab ##

1. Form dikirim dengan `POST /courses` dan diterima `CourseController@store`.

2. Laravel memvalidasi `StoreCourseRequest` sebelum baris pertama `CourseController@store` dijalankan. Aturan `sks` saat ini adalah integer 1–255, jadi nilai contoh `99` justru lolos. Untuk memicu validasi gagal pada aplikasi ini, gunakan `sks=0` atau `lecturer_id` yang bukan dosen yang ada.

3. Jika validasi gagal, Laravel menangani `ValidationException` dan mengarahkan kembali ke URL sebelumnya (berdasarkan URL referer/riwayat request). Redirect ini ditentukan oleh exception handler dan redirector Laravel, bukan oleh method `store`. Laravel juga mem-flash error dan input lama ke session agar tersedia setelah redirect.

4. Directive `@error('sks')` membaca pesan untuk key `sks` dari error bag `$errors` yang dibagikan ke view setelah redirect.

5. `old('sks')` membaca input lama yang disimpan sementara sebagai flash data di session. Nilai itu tersedia pada request setelah redirect untuk mengisi ulang form, bukan disimpan permanen.

6. Perintah baca konfigurasi lokal `php artisan tinker --execute="echo config('session.cookie');"` menghasilkan **`laravel-session`**. DevTools tetap perlu dipakai untuk memastikan cookie itu benar-benar diterima browser; nilai cookie (session ID) seharusnya berubah setelah autentikasi.
