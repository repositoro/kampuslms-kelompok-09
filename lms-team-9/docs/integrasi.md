# Integrasi dan Uji Alur

Dokumen ini mencatat bukti yang benar-benar diperoleh untuk build akhir. Uji lokal tidak dianggap sebagai pengganti uji alur penuh di server produksi.

## Bukti yang sudah diperoleh

| Pemeriksaan | Hasil |
|---|---|
| `php artisan test` dari `lms-team-9` | Lulus: 111 tes, 682 assertion. Termasuk alur demo end-to-end, otorisasi, API, kalender, dan halaman error. |
| `vendor/bin/pint --test` dari `lms-team-9` | Lulus setelah Pint diterapkan ke kode PHP. |
| `GET https://kampuslms-kelompok-09-production.up.railway.app/` | HTTP 200; pemeriksaan read-only. |
| `GET https://kampuslms-kelompok-09-production.up.railway.app/up` | HTTP 200; pemeriksaan read-only endpoint health Laravel. |
| Alur berautentikasi di produksi | Belum dijalankan. Belum ada akun uji produksi yang disediakan dan tindakan tulis dapat mengubah data nyata. |
| Versi commit yang aktif di produksi | Belum terverifikasi; respons aplikasi tidak mempublikasikan SHA/release. |
| CI untuk perubahan lokal ini | Belum berjalan di GitHub karena perubahan belum dipush. CI pada commit sebelumnya sukses, tetapi bukan bukti untuk perubahan ini. |

Jangan memasukkan cookie, token, password, data mahasiswa, atau informasi pribadi ke laporan maupun screenshot.

## Temuan lokal dan perbaikannya

| Temuan | Perbaikan | Bukti |
|---|---|---|
| Belum ada halaman kustom untuk HTTP 419. | Menambahkan `resources/views/errors/419.blade.php`. | `ErrorPagesTest` memeriksa status dan isi halaman. |
| Default konfigurasi aplikasi memakai UTC walau tenggat dan formulir ditampilkan dalam waktu lokal Indonesia. | Default timezone menjadi `Asia/Jakarta`; ekspor ICS tetap mengubah waktu lokal ke UTC. | Tes ekspor ICS memastikan jam 10.00 WIB menjadi 03.00 UTC. |
| Format tanggal berbahasa Inggris dapat muncul pada halaman berbahasa Indonesia. | Menggunakan `translatedFormat()` untuk tanggal tampilan dan locale default `id`. | Tanggal tampilan menggunakan bulan terjemahan Carbon; seluruh tes lolos. |
| Pemeriksaan Pint awal menemukan file PHP lama yang belum sesuai formatter. | Menjalankan Pint pada kode PHP aplikasi dan menambahkan pemeriksaan Pint ke CI. | `vendor/bin/pint --test` lulus secara lokal. |
| Halaman daftar utama telah memakai komponen/percabangan empty state. | Dipertahankan agar pesan kosong spesifik per halaman tidak hilang. | Pemeriksaan view mencakup mata kuliah, pengguna, tugas, materi, nilai, notifikasi, dashboard, kalender, dan detail mata kuliah. |

Temuan di atas berasal dari inspeksi workspace dan tes lokal, bukan dari transaksi di server produksi.

## Skenario uji produksi yang harus diselesaikan

Jalankan hanya dengan persetujuan pemilik deployment dan akun uji khusus. Gunakan data buatan, catat ID data uji, dan hapus hanya data yang dibuat untuk sesi uji setelah pemilik menyetujui pembersihannya.

| Langkah | Alur | Bukti yang dicatat |
|---|---|---|
| 1 | Masuk sebagai admin, dosen, dan mahasiswa uji; pastikan dashboard dan navigasi tiap peran sesuai. | Peran uji, waktu, hasil tanpa menyertakan kredensial. |
| 2 | Admin membuat mata kuliah dan mendaftarkan mahasiswa uji; dosen pengampu membuka kelas. | ID data uji dan hasil akses. |
| 3 | Dosen menambah materi dan tugas terbit dengan tenggat uji. | Hasil simpan, materi tampil, tugas tampil. |
| 4 | Mahasiswa membuka tugas, mengumpulkan berkas uji, lalu memeriksa status dan notifikasi. | Status pengumpulan/notifikasi; jangan lampirkan berkas pribadi. |
| 5 | Dosen memeriksa pengumpulan, memberi nilai dan umpan balik; mahasiswa melihat nilai. | Nilai uji dan hasil kedua sisi. |
| 6 | Periksa kalender dan ekspor ICS; pastikan waktu tampil WIB dan event ICS berakhir dengan waktu UTC yang benar. | Screenshot redacted dan waktu uji yang diketahui. |
| 7 | Periksa halaman daftar kosong dengan akun/data uji yang sesuai serta status 403, 404, 419, dan 500 melalui cara aman yang disetujui. | Kode status dan tampilan; jangan memicu 500 dengan data nyata. |
| 8 | Uji batas akses: mahasiswa tidak dapat membuka kelas lain atau mengunduh berkas milik orang lain. | Status penolakan tanpa mengakses data mahasiswa nyata. |

## Hasil uji yang wajib dilengkapi sebelum klaim produksi

- Tester dan tanggal/waktu pengujian.
- SHA/release yang sedang dilayani produksi.
- Akun/peran uji (nama samaran saja), tanpa menyimpan kredensial.
- Hasil setiap langkah, temuan, perbaikan, dan pengujian ulang.
- Bukti yang sudah disamarkan dari token, cookie, alamat email, serta data pribadi.

Sampai informasi tersebut tersedia, alur penuh produksi dan status versi terbaru tetap **belum terverifikasi**.
