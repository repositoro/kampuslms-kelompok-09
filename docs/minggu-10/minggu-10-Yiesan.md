## Soal ##

1. Matikan worker, buat tugas baru, lalu periksa tabel `jobs`.
2. Baca payload job. Apakah nama Listener dan ID tugas dapat dikenali? Jalankan worker dan periksa kembali tabel `jobs`.
3. Periksa tabel `notifications`. Berapa baris muncul dan apakah sesuai jumlah mahasiswa?
4. Baca `data` pada satu notifikasi.
5. Adakah data yang tidak seharusnya berada di payload notifikasi?


## Jawab ##

1. Pada konfigurasi lokal `QUEUE_CONNECTION=database`. Jika tugas dipublikasikan saat worker mati, event `AssignmentPublished` membuat job listener `SendAssignmentNotification` menunggu di tabel `jobs`. Saat diperiksa, database lokal memiliki **0 course, 0 job, dan 0 notifikasi**, jadi percobaan membuat tugas tidak dijalankan dan tidak ada payload aktual untuk dikutip.

2. Event memakai `SerializesModels`; payload job mengenali listener dan membawa identifier model assignment, bukan snapshot penuh model. Setelah worker sukses, Laravel menghapus job dari antrean. Saya tidak menjalankan worker karena tidak ada job latihan di tabel.

3. Tabel `notifications` berisi **0 baris**. Jumlah tersebut tidak dapat dibandingkan dengan jumlah mahasiswa untuk tugas tertentu karena belum ada course maupun tugas yang dipublikasikan di database lokal.

4. Belum ada record `data` aktual untuk dibaca. Dari kelas notifikasi, `NewAssignmentNotification` menyimpan `type`, ID tugas/course, nama course, judul, due date, pesan, dan URL.

5. Payload grade tidak menyimpan score atau feedback; `GradeNotification` hanya memberi tahu bahwa nilai telah keluar. Data yang terlihat di kode adalah ID dan metadata tugas/course, bukan nilai sensitif. Listener juga memiliki `tries=3`, `backoff=10`, dan method `failed()` untuk mencatat kegagalan.
