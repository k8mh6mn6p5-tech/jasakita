# JasaKita

**Proyek akhir Pemrograman Web · Kelas D**

Pencari jasa dapat menemukan pekerja di 10 kecamatan Kota Bandung, membandingkan perkiraan tarif dan ulasan, lalu mengajukan pesanan. Pekerja mengelola profil dan permintaan. Admin mengelola katalog dan akun serta memoderasi ulasan.

## Menjalankan ZIP di Mac

1. Ekstrak ZIP. Buka Terminal di folder JasaKita yang berisi file `artisan`.
2. Pastikan `php -v` menunjukkan versi minimal 8.4.1. Paket ini diuji dengan PHP 8.5.3 dan Laravel 13.48.0. Gunakan PHP CLI Homebrew jika PHP bawaan XAMPP lebih lama.
3. Jalankan `php demo.php`. Alternatif untuk Mac adalah `zsh Mulai.command`. Di Windows gunakan `Mulai.bat` dengan PHP CLI yang tersedia di PATH.
4. Buka alamat yang dicetak Terminal, biasanya [http://127.0.0.1:8000](http://127.0.0.1:8000). Biarkan Terminal terbuka. Tekan Ctrl+C untuk berhenti.
5. Masuk menggunakan akun di bawah. Untuk melihat dua peran bersamaan, gunakan satu jendela biasa dan satu jendela privat.

ZIP menyertakan vendor Composer, aset lokal, dan salinan database demo. Peluncur membuat .env dan kunci lokal pada pemakaian pertama. Peluncur hanya menyalin cadangan bila berkas database belum ada. Tidak ada langkah npm, CDN, atau pembuatan symlink. Gunakan `php demo.php --setup` untuk menyiapkan data tanpa membuka server.

## Akun latihan

| Peran | Email | Kata sandi |
|---|---|---|
| Pencari jasa | rina@jasakita.test | Rina123! |
| Pekerja dengan ulasan | dedi@jasakita.test | Dedi123! |
| Pekerja tanpa ulasan | budi@jasakita.test | Budi123! |
| Admin | admin@jasakita.test | Admin123! |

Gunakan data fiktif selama latihan. Jangan gunakan akun atau database demo ini pada server publik. Foto pekerja dibuat dengan AI untuk ilustrasi. Tarif, identitas, kontak, dan ulasan merupakan simulasi.

## Menjalankan dari kode sumber

PHP memerlukan PDO SQLite, mbstring, OpenSSL, Fileinfo, XML, DOM, Ctype, Tokenizer dan ekstensi standar Laravel. Aktifkan GD untuk pengujian gambar. Bila menginstal dari Git tanpa vendor dan cadangan, gunakan Composer 2.

```sh
composer install
php demo.php
```

Seeder menyiapkan 28 akun, 20 profil, 8 kategori, 26 keahlian, 74 pekerjaan selesai, dan 74 ulasan. Zona waktu menggunakan Asia/Jakarta. Seeder menolak database yang sudah berisi akun atau kategori.

## Konfigurasi MySQL atau MariaDB

Untuk pengembangan kelompok, siapkan database kosong bernama jasakita dengan utf8mb4 dan akun yang berhak mengakses database tersebut. Salin .env.example menjadi .env bila belum tersedia, lalu ubah variabel berikut. Sesuaikan port dan kredensial di komputer masing-masing.

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jasakita
DB_USERNAME=nama_pengguna_lokal
DB_PASSWORD=kata_sandi_lokal
```

Aktifkan pdo_mysql. Jalankan `php artisan key:generate` hanya jika APP_KEY masih kosong. Lanjutkan dengan perintah berikut di lingkungan lokal.

```sh
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

Peluncur demo menggunakan SQLite. Migrasi MySQL tersedia tetapi belum dijalankan pada server MySQL. Jangan mengimpor file SQLite ke phpMyAdmin. Untuk foto, atur upload_max_filesize minimal 2M dan post_max_size lebih dari 8M agar empat gambar dapat diunggah sekaligus.

## Pengujian dan pemulihan

Jalankan `php artisan test` menggunakan konfigurasi pengujian bawaan. Tes memakai SQLite dalam memori. Jangan arahkan lingkungan uji ke database yang berisi data penting. Lihat [hasil pengujian](docs/Pengujian.md) dan [alur demonstrasi](docs/Demo.md).

Untuk kembali ke kondisi awal, hentikan server dan pindahkan database/database.sqlite serta berkas pendampingnya ke lokasi cadangan terpisah. Jalankan kembali `php demo.php`. Salinan awal ada di docs/demo.sqlite. Foto unggahan pengguna berada di storage/app/private/photos dan perlu dicadangkan terpisah.

## Modul dan rencana pembagian tugas

| Anggota | Modul | Lokasi utama |
|---|---|---|
| Souma Dwi Andhika · L200240246 | Autentikasi dan profil pekerja | AccountController, Role, WorkerProfile, profile.blade.php |
| Nuddar Hyuuga Reino Refonsa · L200240276 | Kategori, keahlian dan pencarian | AdminController, MarketController, Category, Skill, catalog.blade.php |
| Yonan Fadhilah Malik Rasyalakstya · L200240265 | Pesanan, perubahan status, ulasan dan rating | OrderController, Booking, Review, order.blade.php, rate.blade.php |

Controller berada di app/Http/Controllers, model di app/Models, tampilan di resources/views, dan rute di routes/web.php. Skema berada di database/migrations. Aset antarmuka berada di public/assets. Lisensi Plus Jakarta Sans dan Lucide terdapat di docs.

Rencana repositori kelompok adalah [Souma171006/PemwebFramework](https://github.com/Souma171006/PemwebFramework). Salinan ini belum disinkronkan. Periksa cabang kelompok sebelum penggabungan. Hindari mengunggah ZIP, vendor, database, .env, hasil pengujian sementara, atau file unggahan pribadi ke Git.

## Sebelum penilaian daring

Gunakan hosting yang mendukung PHP dan MySQL. Arahkan document root hanya ke public, sediakan ruang tulis persisten untuk storage dan bootstrap/cache, pasang dependensi melalui composer install --no-dev --optimize-autoloader dan jalankan migrasi produksi dengan php artisan migrate --force pada database yang sudah dicadangkan. Atur APP_ENV=production, APP_DEBUG=false, APP_URL HTTPS, SESSION_SECURE_COOKIE=true dan kunci khusus lingkungan tersebut. Buat akun penilai terpisah dengan kata sandi baru. Seeder lokal sengaja diblokir pada produksi. Uji URL, penyimpanan foto, pembatasan peran, dan riwayat pesanan sebelum dibagikan.
