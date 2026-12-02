# Laporan Proyek KampusLMS

## Ringkasan

KampusLMS adalah aplikasi pembelajaran berbasis Laravel 12 untuk mengelola akun dan peran, mata kuliah, pendaftaran mahasiswa, materi, tugas, pengumpulan, penilaian, notifikasi, kalender akademik, serta API v1. Antarmuka web menggunakan Blade; API menggunakan Laravel Sanctum.

Laporan ini merangkum keadaan source code dan bukti yang tersedia pada repository. Uji lokal berhasil, tetapi uji alur penuh dan SHA aplikasi produksi belum terverifikasi. Karena itu laporan tidak menyatakan seluruh checklist produksi selesai.

## Ruang lingkup dan rancangan

- **Aktor:** admin, dosen, mahasiswa.
- **Alur utama:** admin menyiapkan mata kuliah dan peserta; dosen mengelola materi/tugas dan memberi nilai; mahasiswa melihat materi, mengumpulkan tugas, serta memeriksa nilai dan notifikasi.
- **Keamanan:** autentikasi web/API, middleware peran, policy, validasi request, file privat, dan pembatasan akses berdasarkan pendaftaran/pemilik.
- **Data:** Laravel Eloquent dengan SQLite sebagai konfigurasi lokal standar; konfigurasi Laravel mendukung database lain.
- **Antarmuka:** Blade, Bahasa Indonesia, zona waktu default `Asia/Jakarta`.
- **Operasional:** Docker, deployment Railway yang tercantum di README, queue database, dan CI GitHub Actions.

## Kontribusi anggota

Ringkasan ini mengikuti commit yang dapat dicocokkan berdasarkan nama/alias author dan judul perubahan. Commit bukan catatan lengkap untuk pekerjaan di luar Git; pembagian dan pemahaman fitur perlu dikonfirmasi oleh masing-masing anggota.

| Anggota | Area yang tampak pada riwayat commit |
|---|---|
| Yiesan Daffa Azrikfi | CRUD mata kuliah, konfigurasi Railway/Docker, dan pekerjaan build/performa. |
| Zaskiya Salwa Nafitri | CRUD pengguna, alur tugas/penilaian, serta kalender akademik dan ekspor ICS. |
| Vera Friska | Factory/seeder, autentikasi/API, serta notifikasi asinkron dan queue. |
| Toro Ababil Tamami Darojat | Migrasi/frontend, CI, deployment/HTTPS, dokumentasi, dan integrasi. |

### Walkthrough lintas fitur

| Anggota | Fitur yang dipelajari di luar kontribusi utama | Bukti walkthrough |
|---|---|---|
| Yiesan Daffa Azrikfi | Belum dicatat | Lengkapi setelah walkthrough tim. |
| Zaskiya Salwa Nafitri | Belum dicatat | Lengkapi setelah walkthrough tim. |
| Vera Friska | Belum dicatat | Lengkapi setelah walkthrough tim. |
| Toro Ababil Tamami Darojat | Belum dicatat | Lengkapi setelah walkthrough tim. |

## Validasi

| Perintah/pemeriksaan | Hasil |
|---|---|
| `php artisan test` dari `lms-team-9` | Lulus: 111 tes, 682 assertion. |
| `vendor/bin/pint --test` dari `lms-team-9` | Lulus setelah format Pint diterapkan. |
| Produksi `GET /` dan `GET /up` | HTTP 200; read-only, bukan uji alur penuh. |
| Alur transaksi di produksi | Belum dilakukan; memerlukan persetujuan dan akun/data uji. |
| CI untuk perubahan lokal | Belum berjalan sebelum perubahan dipush. |
| Commit/release produksi | Belum dapat dibuktikan dari respons server. |

Lihat [dokumen integrasi](integrasi.md) untuk skenario uji produksi dan batas bukti.

## Temuan dan tindak lanjut

- Halaman 403, 404, dan 500 sudah tersedia; halaman 419 ditambahkan dan semua empat status memiliki tes tampilan/status.
- Default zona waktu diselaraskan ke WIB dan tanggal tampilan menggunakan terjemahan locale Indonesia. Ekspor ICS tetap menggunakan UTC.
- Empty state sudah ada pada halaman daftar utama; inspeksi menemukan komponen atau pesan kosong pada mata kuliah, pengguna, tugas, materi, nilai, notifikasi, dashboard, kalender, dan detail kelas.
- Pint telah dijalankan dan pemeriksaan format dimasukkan ke workflow CI.
- Alur penuh server produksi, SHA deployment, status CI untuk perubahan ini, tinjauan kode mati, dan walkthrough fitur lintas anggota masih perlu bukti lanjutan.

## Refleksi

Pengujian terotomasi menunjukkan alur inti aplikasi dapat dijalankan secara lokal, termasuk otorisasi, pengumpulan dan penilaian tugas, notifikasi, kalender, serta ekspor ICS. Pemisahan policy dan pemeriksaan akses berkas privat penting karena tampilan yang benar saja tidak cukup untuk melindungi data.

Perubahan timezone juga memperlihatkan bahwa tanggal lokal dan format ekspor memiliki kebutuhan berbeda: antarmuka harus konsisten dengan WIB, sedangkan iCalendar perlu waktu UTC. Tes otomatis membantu menangkap perbedaan tersebut sebelum rilis.

Keterbatasan yang tersisa adalah kurangnya bukti deployment: status HTTP yang sehat tidak membuktikan alur pengguna berfungsi atau bahwa production menjalankan commit terkini. Tim perlu melakukan walkthrough lintas fitur dan uji produksi dengan data uji yang disetujui, lalu mencatat SHA, hasil, temuan, dan perbaikannya. Refleksi personal tiap anggota sebaiknya ditambahkan setelah walkthrough agar laporan tidak mengarang pengalaman individu.

## Status checklist build akhir

| Butir | Status berbasis bukti |
|---|---|
| Alur penuh di server produksi | Belum; hanya health/read-only smoke test. |
| Empty state di halaman daftar | Ada pada halaman daftar utama; perlu validasi visual produksi. |
| Halaman error 403/404/419/500 | Ada; tes lokal lulus untuk seluruh status. |
| Bahasa, istilah, tanggal, pesan | Locale dan tanggal tampilan diperbaiki; audit semua string/istilah belum tuntas. |
| Pint dan debug output | Pint lulus; pencarian `dd()`, `dump()`, `console.log` tidak menemukan pemanggilan di source. Penghapusan kode mati belum diaudit menyeluruh. |
| README dan tabel kontribusi | Tabel diisi dari bukti commit dengan batasan kontribusi dijelaskan. |
| Dokumen `docs/` final | Dokumen integrasi dan laporan ditambahkan; dokumen lama belum semuanya ditinjau ulang menyeluruh. |
| Laporan dan refleksi | Laporan tersedia; refleksi kolektif berbasis bukti, refleksi personal masih menunggu anggota. |
| CI dan versi produksi | Lokal hijau; CI perubahan lokal dan SHA production belum terverifikasi. |
| Walkthrough fitur lintas anggota | Belum dicatat; tabel walkthrough disediakan untuk diisi setelah sesi tim. |
