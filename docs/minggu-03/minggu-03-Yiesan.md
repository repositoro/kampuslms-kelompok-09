## Soal ##

1. Gambar ulang ERD dari spesifikasi, lalu tentukan perilaku `onDelete` setiap foreign key dan alasannya.
2. Jika seorang dosen dihapus, apa yang terjadi pada mata kuliahnya? Mengapa dirancang demikian?
3. Mengapa `grades.submission_id` harus `unique`, bukan hanya index biasa?

## Jawab ##

1. Relasi utama berdasarkan migration:
   - `courses.lecturer_id` mengacu ke `users.id` dengan `restrictOnDelete`.
   - `course_user.course_id` dan `course_user.user_id` mengacu ke `courses` dan `users`, keduanya `cascadeOnDelete`; pasangan itu unik agar mahasiswa tidak terdaftar dua kali pada mata kuliah yang sama.
   - `materials.course_id` dan `materials.uploaded_by` mengacu ke `courses` dan `users`, keduanya cascade.
   - `assignments.course_id` dan `assignments.created_by` mengacu ke `courses` dan `users`, keduanya cascade.
   - `submissions.assignment_id` dan `submissions.user_id` mengacu ke `assignments` dan `users`, keduanya cascade. Pasangan `assignment_id` + `user_id` unik agar satu mahasiswa hanya memiliki satu record pengumpulan per tugas; pengumpulan ulang memperbarui record tersebut.
   - `grades.submission_id` dan `grades.graded_by` mengacu ke `submissions` dan `users`, keduanya cascade.
   - `academic_events.created_by` mengacu ke `users` dengan cascade.

   Secara ringkas, satu `Course` memiliki banyak `Material` dan `Assignment`; mahasiswa terhubung ke `Course` lewat pivot `course_user`; satu `Assignment` memiliki banyak `Submission`; satu `Submission` memiliki paling banyak satu `Grade`.

2. Penghapusan permanen dosen yang masih menjadi pengampu mata kuliah ditolak oleh foreign key `restrictOnDelete`, agar data mata kuliah tidak ikut terhapus tanpa keputusan eksplisit. Model `User` juga memakai soft delete, jadi penghapusan biasa menandai akun terhapus tanpa langsung menghapus baris atau memicu foreign key.

3. `unique('submission_id')` menegakkan aturan satu nilai untuk satu pengumpulan. Index biasa hanya mempercepat pencarian dan masih mengizinkan beberapa baris nilai untuk submission yang sama; unique index sekaligus menjaga integritas data.
