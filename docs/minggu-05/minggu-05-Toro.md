## Soal ##

1. Jalankan `php artisan route:list --except-vendor`. Salin keluarannya ke catatan.
2. Tandai setiap route yang menerima parameter model (`{course}`, `{assignment}`, dan seterusnya).
3. Untuk setiap route bertanda, jawab siapa yang boleh mengakses dan apa yang mencegah pengguna lain.
4. Buat tabel "Daftar Titik Rawan IDOR" di file minggu 5.

## Jawab ##

1. `php artisan route:list --except-vendor` menampilkan **81 route**.

2–3. Berikut semua path aplikasi yang menerima parameter model menurut `route:list`. Method yang tertera di satu baris menggunakan path yang sama; akses tetap diperiksa pada server oleh middleware dan Policy/Gate.

   **Route web**

   | Method dan route | Siapa yang boleh | Perlindungan |
   |---|---|---|
   | `GET, PUT/PATCH, DELETE /admin/users/{user}`; `GET /admin/users/{user}/edit` | Admin | `auth`, `role:admin`, pemeriksaan `UserPolicy` di controller |
   | `GET, PUT/PATCH, DELETE /courses/{course}`; `GET /courses/{course}/edit` | Pengguna login sesuai hak atas course; operasi perubahan sesuai policy | `auth`, `CoursePolicy`, dan `Gate::authorize()` di controller |
   | `POST /courses/{course}/enrollments`; `DELETE /courses/{course}/enrollments/{student}` | Admin atau dosen pengampu sesuai aksi | `auth`, pemeriksaan izin pengelolaan enrollment pada `CoursePolicy` |
   | `GET /dosen/courses/{course}/materials`; `GET /dosen/courses/{course}/materials/create`; `POST /dosen/courses/{course}/materials` | Membaca: role yang diizinkan dan pengguna yang berhak atas course; mengelola: admin/dosen pengampu | `auth`, `role` sesuai aksi, `scopeBindings()`, `MaterialPolicy` |
   | `GET /dosen/materials/{material}`; `GET /dosen/materials/{material}/edit`; `PUT/PATCH /dosen/materials/{material}`; `DELETE /dosen/materials/{material}` | Membaca sesuai izin materi; mengelola admin/dosen pengampu | `auth`, `role` sesuai aksi, `scopeBindings()`, `MaterialPolicy` |
   | `GET /dosen/courses/{course}/assignments`; `GET /dosen/courses/{course}/assignments/create`; `POST /dosen/courses/{course}/assignments` | Membaca: role yang diizinkan dan pengguna yang berhak atas course; mengelola: admin/dosen pengampu | `auth`, `role` sesuai aksi, `scopeBindings()`, `AssignmentPolicy` |
   | `GET /dosen/assignments/{assignment}`; `GET /dosen/assignments/{assignment}/edit`; `PUT/PATCH /dosen/assignments/{assignment}`; `DELETE /dosen/assignments/{assignment}` | Membaca sesuai izin assignment; mengelola admin/dosen pengampu | `auth`, `role` sesuai aksi, `scopeBindings()`, `AssignmentPolicy` |
   | `GET /dosen/assignments/{assignment}/submissions` | Admin atau dosen pengampu | `auth`, role admin/dosen, dan `SubmissionPolicy::viewAny` |
   | `GET /dosen/courses/{course}/grades`; `PUT /dosen/submissions/{submission}/grade` | Dosen pengampu | `auth`, `role:dosen`, pemeriksaan policy pada proses penilaian |
   | `GET /mahasiswa/assignments/{assignment}`; `POST /mahasiswa/assignments/{assignment}/submissions` | Mahasiswa yang boleh mengakses assignment/course | `auth`, `role:mahasiswa`, `scopeBindings()`, `AssignmentPolicy`/`SubmissionPolicy` |
   | `GET /materials/{material}/download`; `GET /submissions/{submission}/download` | Pengguna login yang berhak atas materi/submission | `auth`, `Gate::authorize()`, `MaterialPolicy`/`SubmissionPolicy` |
   | `PATCH /notifications/{id}/read` | Pemilik notifikasi | `auth`, notifikasi dicari melalui relasi `$request->user()->notifications()` |

   **Route API**

   | Method dan route | Siapa yang boleh | Perlindungan |
   |---|---|---|
   | `GET /api/v1/courses/{course}`; `PUT, PATCH, DELETE /api/v1/courses/{course}` | Membaca sesuai hak atas course; perubahan oleh admin | `auth:sanctum`, `role:admin` untuk perubahan, `CoursePolicy` |
   | `GET /api/v1/courses/{course}/materials`; `POST /api/v1/courses/{course}/materials` | Membaca sesuai hak/enrollment; menulis oleh admin/dosen pengampu | `auth:sanctum`; `scopeBindings()` untuk GET; role dan `MaterialPolicy` untuk menulis |
   | `GET /api/v1/courses/{course}/assignments`; `POST /api/v1/courses/{course}/assignments` | Membaca sesuai hak/enrollment; menulis oleh admin/dosen pengampu | `auth:sanctum`; `scopeBindings()` untuk GET; role dan `AssignmentPolicy` untuk menulis |
   | `GET, PUT, PATCH, DELETE /api/v1/materials/{material}`; `GET /api/v1/materials/{material}/download` | Membaca/unduh sesuai hak materi; mengelola admin/dosen pengampu | `auth:sanctum`, role untuk perubahan, `MaterialPolicy` |
   | `GET, PUT, PATCH, DELETE /api/v1/assignments/{assignment}` | Membaca sesuai hak assignment; mengelola admin/dosen pengampu | `auth:sanctum`, role untuk perubahan, `AssignmentPolicy` |
   | `GET /api/v1/assignments/{assignment}/submissions`; `POST /api/v1/assignments/{assignment}/submissions` | Daftar sesuai hak assignment; submit oleh mahasiswa terdaftar | `auth:sanctum`; `scopeBindings()` untuk GET; `SubmissionPolicy` |
   | `GET /api/v1/submissions/{submission}`; `GET /api/v1/submissions/{submission}/download` | Mahasiswa pemilik, dosen pengampu, atau admin sesuai aksi | `auth:sanctum`, `SubmissionPolicy` |
   | `GET, POST, PUT /api/v1/submissions/{submission}/grade` | Membaca sesuai izin nilai; memberi/mengubah nilai oleh dosen pengampu | `auth:sanctum`, `role:dosen` untuk menulis, `GradePolicy` |

   Route model binding menemukan record dari parameter, tetapi tidak memberikan izin akses dengan sendirinya. Parameter `{id}` atau UUID juga tidak mencegah IDOR; setiap aksi tetap memerlukan pengecekan otorisasi. Alias middleware `role` didaftarkan di `bootstrap/app.php`.

4. Tabel yang diminta sudah berada di dokumen ini:

   | Sumber daya | Risiko jika ID diganti | Perlindungan di kode |
   |---|---|---|
   | Submission | Mahasiswa mencoba melihat atau mengunduh submission mahasiswa lain | `SubmissionPolicy::view` membatasi mahasiswa ke pemiliknya; controller download memanggil `Gate::authorize` |
   | Material | Pengguna mencoba membuka atau mengunduh materi dari course yang tidak boleh diakses | `MaterialPolicy` dan `Gate::authorize`; download menggunakan controller, bukan URL file publik |
   | Assignment nested | Parameter assignment menunjuk ke course berbeda | `scopeBindings()` pada grup route nested, lalu `AssignmentPolicy` |
   | Course | Dosen atau mahasiswa mengganti ID course di URL | `CoursePolicy::view` memeriksa dosen pengampu atau enrollment mahasiswa |

   Kesimpulan: parameter `{id}` atau UUID saja tidak mencegah IDOR; izin harus dicek di server untuk setiap operasi.
