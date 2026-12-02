## Soal ##

1. Berkas mana yang menangani POST login? Method apa?
2. Di mana `Auth::attempt()` atau setaranya dipanggil?
3. Di mana `session()->regenerate()` dipanggil? Mengapa?
4. Di mana kata sandi di-hash?
5. Bandingkan cookie session di DevTools sebelum dan sesudah login.
6. Logout, lalu tekan tombol Back. Apa yang terjadi? Kenapa?


## Jawab ##

1. Route `POST /login` di `routes/web.php` ditangani `App\Http\Controllers\Auth\LoginController`, method `store`.

2. Method `LoginController::store()` memvalidasi email dan password, lalu memanggil `Auth::attempt($credentials, $request->boolean('remember'))`. Jika kredensial salah, ia melempar `ValidationException`.

3. Setelah `Auth::attempt()` berhasil, method memanggil `$request->session()->regenerate()` sebelum redirect ke dashboard. Ini mengganti session ID setelah login untuk mencegah session fixation.

4. Model `User` mendefinisikan cast `'password' => 'hashed'`, jadi Laravel meng-hash password saat disimpan melalui model. Kolom password juga disembunyikan dari serialisasi melalui `$hidden`.

5. Konfigurasi lokal menetapkan nama cookie **`laravel-session`**. Test request login lokal membandingkan session ID sebelum dan sesudah autentikasi dan memastikan ID berubah. Nilai cookie di DevTools browser tidak dibaca, jadi tidak dicantumkan.

6. Logout memanggil `session()->invalidate()` dan `regenerateToken()`. Tombol Back bisa saja menampilkan halaman yang masih tersimpan di cache browser, tetapi request baru ke route terlindungi akan ditolak/diarahkan ke login karena session sudah tidak berlaku.
