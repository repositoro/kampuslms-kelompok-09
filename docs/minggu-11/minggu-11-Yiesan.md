## Soal ##

1. Catat jumlah query, waktu, dan memori untuk tujuh halaman yang diminta modul.
2. Urutkan halaman terburuk dan temukan query N+1 pada halaman terburuk.
3. Jalankan `EXPLAIN` pada salah satu query lambat; catat hasil `type` dan `rows`.

## Jawab ##

1. Tabel `lms-team-9/docs/performa.md` mencatat query sesudah optimasi. Tes performa memakai fixture lokal tetap; waktu dan memori tidak dicatat.

   | Halaman | Jumlah query | Waktu (ms) | Memori |
   |---|---:|---:|---:|
   | Daftar mata kuliah admin | 4 | Tidak dicatat | Tidak dicatat |
   | Detail mata kuliah dosen | 10 | Tidak dicatat | Tidak dicatat |
   | Daftar tugas dosen | 5 | Tidak dicatat | Tidak dicatat |
   | Daftar pengumpulan dosen | 8 | Tidak dicatat | Tidak dicatat |
   | Rekap nilai dosen | 7 | Tidak dicatat | Tidak dicatat |
   | Dashboard mahasiswa | 8 | Tidak dicatat | Tidak dicatat |
   | Dashboard dosen | 4 | Tidak dicatat | Tidak dicatat |

   Nilai query berasal dari tes `PerformanceBudgetTest`; fixture uji berbeda dari `migrate:fresh --seed` penuh, jadi angka itu bukan hasil pengukuran dataset production.

2. Berdasarkan query count, yang tertinggi di antara tujuh halaman adalah detail mata kuliah dosen (10), lalu daftar pengumpulan dan dashboard mahasiswa (masing-masing 8), kemudian rekap nilai (7). `docs/performa.md` menjelaskan bahwa relasi kini di-eager-load; `Model::preventLazyLoading()` aktif di non-production. Tidak ada dump SQL yang menunjukkan query berulang pada hasil test ini, sehingga saya tidak mengklaim pola N+1 spesifik masih muncul.

3. Tes `PerformanceBudgetTest` menjalankan `EXPLAIN QUERY PLAN` untuk query tugas mendatang. SQLite tidak menghasilkan kolom MySQL `type` dan `rows`; hasil aktualnya: `SEARCH assignments USING INDEX assignments_course_status_due_index (course_id=? AND status=? AND due_at>?)`. Artinya query memakai composite index tersebut. Query plan dan estimasi `type/rows` MySQL belum tersedia.
