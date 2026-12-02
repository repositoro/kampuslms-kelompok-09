## Soal ##

1. Berapa commit atas nama Anda dan bagaimana perbandingannya dengan anggota lain?
2. Adakah minggu tanpa commit?
3. Berapa persen pesan commit yang mengikuti Conventional Commits?
4. Temukan satu pesan commit buruk dan tulis versi yang lebih baik.
5. Temukan commit terbesar Anda; apakah seharusnya dipecah?

## Jawab ##

1. `git shortlog -sn` pada branch saat ini mencatat **28 commit** atas nama `Vera Friska`; `ToroAbabil` tercatat 32 dan `SanLearningCoding` 20. Git menggabungkan berdasarkan nama author yang ditampilkan, bukan bukti seluruh kontribusi individu.

2. Git tidak menyimpan nomor minggu kuliah. Riwayat author Vera memiliki subject yang menyebut minggu 6, 7, dan 10, sedangkan banyak commit lain berupa merge atau tidak menyebut minggu. Karena batas minggu akademik tidak tercatat di Git, minggu tanpa commit tidak dapat dipastikan hanya dari log ini.

3. Dari 124 subject commit pada branch ini, 35 sesuai pola Conventional Commits (`feat`, `fix`, `docs`, `refactor`, `perf`, `test`, dan jenis lain), yaitu **28,2%**.

4. Pesan `perbaikan week-10` kurang menjelaskan perubahan. Alternatif: `fix: perbaiki notifikasi dan otorisasi minggu 10`.

5. Commit terbesar author Vera yang terukur adalah `380b5aa1 final week-7`, sekitar 4.378 baris perubahan. Sebaiknya dipecah per fitur/lapisan agar lebih mudah direview. Ini evaluasi saja; riwayat Git tidak ditulis ulang.
