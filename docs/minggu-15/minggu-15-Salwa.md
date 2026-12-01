## Soal ##

1. A membuka satu fitur yang ia tulis dan menjelaskan alurnya ke B.
2. B bertanya sampai bisa menjelaskan ulang fitur itu tanpa bantuan A.
3. Bertukar peran.
4. Catat fitur yang dipelajari dan pertanyaan yang belum terjawab.


## Jawab ##

1–3. Sesi tatap muka/berpasangan dengan anggota lain belum dilakukan, jadi saya tidak mengarang percakapan atau jawaban dari pasangan. Untuk bahan diskusi, saya menelusuri fitur **Kalender Akademik**, yang README kelompok cantumkan dalam pembagian tugas anggota lain:
   - Admin membuka form melalui route `admin/academic-events/create`; `AcademicEventController::create()` menjalankan `Gate::authorize('create', AcademicEvent::class)`.
   - `AcademicEventPolicy::create()` hanya mengizinkan role `admin`.
   - Saat disimpan, controller memvalidasi judul, deskripsi, lokasi, waktu mulai, dan waktu selesai (harus setelah waktu mulai), lalu mencatat `created_by`.
   - `CalendarController` menampilkan acara dan tenggat tugas per hari/bulan. Daftar course disaring dengan `Course::forUser()`; mahasiswa hanya melihat assignment berstatus `published`.
   - Pertanyaan untuk pasangan: “Apakah acara akademik memang dimaksudkan tampil global untuk semua pengguna login, atau seharusnya juga dibatasi per course?”

4. Fitur yang dipelajari: pembuatan acara kalender dan penggabungannya dengan tenggat tugas. Pertanyaan yang belum terjawab dari anggota penulis fitur adalah apakah acara bersifat global atau seharusnya terkait course; perlu dikonfirmasi saat sesi pasangan.
