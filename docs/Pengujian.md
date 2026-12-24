# Catatan pengujian JasaKita

Pengujian dilakukan melalui kernel HTTP Laravel dengan PHP 8.5.3, Laravel 13.48.0, dan SQLite dalam memori. File pengujian berada di tests/Feature/JasaKitaTest.php. Jalankan `php artisan test` untuk mengulang.

| Kode | Bukti yang diperiksa | Hasil |
|---|---|---|
| AC-01 | Pendaftaran akun aktif, dasbor, keluar dan kembali ke halaman tujuan setelah masuk | Lulus |
| AC-02 | Email dan nomor HP duplikat serta pendaftaran admin ditolak | Lulus |
| AC-03 | Pencarian tukang di Coblong, filter tarif dan rating, hasil kosong, ketersediaan, privasi dan akun nonaktif | Lulus |
| AC-04 | Pesanan baru menunggu tanggapan, alamat dan kontak tersembunyi, tarif tetap, pekerja lain ditolak | Lulus |
| AC-05 | Setelah diterima, kedua pihak melihat kontak. Jadwal yang sudah terisi tidak dapat diterima lagi. Status final terkunci. | Lulus |
| AC-06 | Penyelesaian, batas nilai dan komentar, agregasi, ubah, hapus dan penolakan ulasan kedua | Lulus |
| AC-07 | Pembukaan form dan penyimpanan ulasan sebelum pekerjaan selesai ditolak | Lulus |
| AC-08 | Alasan moderasi wajib, ulasan tersembunyi keluar dari agregat, pemulihan ulasan | Lulus |
| AC-09 | Halaman admin dan pekerja dibatasi, admin tidak dapat menonaktifkan diri atau melihat alamat pesanan | Lulus |
| Tambahan 1 | Render halaman per peran, penambahan kategori dan keahlian, batas hapus dan nonaktif | Lulus |
| Tambahan 2 | Profil pekerja, unggahan yang keliru dan foto valid, penghapusan profil | Lulus |
| Tambahan 3 | Jadwal lampau, deskripsi terlalu pendek, pembatalan dengan alasan dan penolakan | Lulus |
| Tambahan 4 | Perubahan identitas, perlindungan peran dan verifikasi kata sandi lama | Lulus |
| Tambahan 5 | Keahlian yang tidak dimiliki, batas tiga foto dan tampilan portofolio | Lulus |
| Tambahan 6 | Beranda, daftar dengan 12 kartu per halaman dan detail pada 100 profil dan 300 ulasan | Lulus |

**Total 15 tes lulus dengan 184 pemeriksaan.** Tes menguji aplikasi pada tingkat permintaan HTTP. Hasil ini belum mencakup pengujian browser, pengukuran jaringan, beban serentak, atau koneksi MySQL.

## Pemeriksaan sebelum demonstrasi

- [ ] Uji pada lebar 360, 768 dan 1280 piksel. Periksa navigasi, tombol, kartu, serta input tanggal dan waktu.
- [ ] Uji dialog konfirmasi saat menekan batal, hapus, nonaktifkan dan sembunyikan.
- [ ] Uji dua sesi yang berbeda dari pengajuan sampai pemberian ulasan.
- [ ] Uji MySQL pada database pengembangan kosong dan periksa cadangan.
- [ ] Ukur waktu halaman utama, detail dan pencarian pada koneksi 10 Mbps. Target PRD maksimal tiga detik.
- [ ] Tinjau dan gabungkan kode kelompok, lalu uji URL hosting HTTPS dari perangkat lain.

Fitur opsional di luar cakupan pengerjaan ini meliputi verifikasi pekerja, notifikasi otomatis, balasan ulasan dan ekspor CSV. Biaya akhir disepakati langsung oleh kedua pihak tanpa pembayaran melalui aplikasi.
