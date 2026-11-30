
---

## Bug 1 — Mahasiswa lain dapat mengunduh berkas submission

**Gejala.** Mahasiswa A bisa mengunduh berkas jawaban milik mahasiswa B hanya dengan menebak/mengubah ID pada URL `GET /submissions/{submission}/download`. Berkas tetap keluar dengan status `200`, padahal seharusnya hanya pemilik, dosen pengampu, dan admin yang boleh mengakses.

**Cara menemukan penyebab.**
1. Membuat dua akun mahasiswa pada satu mata kuliah dan satu submission milik mahasiswa B.
2. Meminta `/submissions/{id}/download` dengan sesi mahasiswa A. Respons awal `200` membuktikan ada kebocoran.
3. Menelusuri `SubmissionDownloadController` dan menemukan bahwa pengecekan hanya memastikan berkas ada di disk, belum memanggil otorisasi.
4. Menambahkan `Gate::authorize('view', $submission)` dan memindahkan aturan kepemilikan ke `SubmissionPolicy::view` (pemilik + terdaftar di mata kuliah; dosen hanya bila pengampu; admin boleh).

**Test pencegah regresi.**
- `tests/Feature/BuildWeek14Test.php::test_unduhan_submission_ditolak_untuk_bukan_pemilik` — memastikan non-pemilik mendapat `403` dan pemilik tetap `200`.
- `tests/Feature/SubmissionWorkflowTest.php::test_student_can_download_only_their_own_submission` — mengunci perilaku unduhan privat.

---

