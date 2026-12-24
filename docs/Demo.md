# Panduan demo kelompok

Gunakan dua sesi browser yang berbeda. Tab di jendela yang sama biasanya memakai akun yang sama. Siapkan Rina di jendela biasa dan Dedi di jendela privat. Setelah berganti jendela, muat ulang daftar untuk melihat perubahan.

## Alur utama sekitar lima menit

| Waktu | Tindakan | Hal yang ditunjukkan |
|---|---|---|
| 0.00–0.45 | Buka beranda, cari **tukang** di **Coblong**, pilih Dedi Suherman. | Profil, keahlian, area, estimasi Rp150.000 per hari dan enam ulasan awal. |
| 0.45–1.30 | Sebagai Rina, klik **Ajukan Pemesanan**. Pilih tukang kayu, besok pukul 10.00 WIB, alamat fiktif Jalan Contoh No. 25, dan deskripsi di bawah. Catat nomor pesanan. | Status menunggu tanggapan. Harga yang disimpan mengikuti tarif saat permintaan dibuat. |
| 1.30–2.30 | Sebagai Dedi, buka **Permintaan masuk** dan cari nomor tadi. Perlihatkan detail sebelum dan sesudah menekan **Terima**. | Semula hanya area yang terlihat. Setelah diterima, kedua pihak melihat kontak dan alamat. |
| 2.30–3.30 | Simulasikan pekerjaan sudah dikerjakan. Sebagai Dedi pilih **Tandai selesai**. Pada akun Rina buka pesanan, pilih **Beri ulasan**, pilih 5 bintang dan tulis komentar. | Riwayat status tercatat. Profil Dedi menampilkan tujuh ulasan bila ini pesanan demo pertama. |
| 3.30–4.15 | Keluar dari akun Dedi. Masuk sebagai admin, pilih **Ulasan**, cari nomor pesanan yang sama dan sembunyikan dengan alasan uji moderasi. | Ulasan hilang dari halaman publik, jumlah kembali enam. Tampilkan lagi dengan alasan. |
| 4.15–5.00 | Admin mencari Budi di menu Pengguna lalu menonaktifkan akun. Cari Budi sebagai Rina, kemudian aktifkan kembali dari admin. | Pekerja yang nonaktif hilang dari pencarian. Akun admin sendiri tidak dapat dinonaktifkan dari menu ini. |

**Contoh deskripsi** — Tolong perbaiki engsel pintu kayu kamar yang longgar. Saya sudah menyiapkan engsel pengganti.

**Contoh ulasan** — Pintu sudah bisa ditutup dengan lancar. Dedi juga merapikan kembali area kerja.

## Bagian Yonan

Buka app/Http/Controllers/OrderController.php dan tunjukkan tiga bagian berikut.

1. **store** memeriksa jadwal, ketersediaan, dan keahlian. Pesanan menyimpan salinan tarif, satuan, area, dan nama keahlian. Perubahan data profil kemudian tidak mengubah rincian itu.
2. **change** memeriksa pemilik dan transisi yang diperbolehkan. Saat dua permintaan memiliki jadwal identik, pekerja hanya bisa menerima satu. Pembatalan oleh pekerja wajib disertai alasan. Pesanan final tetap disimpan sebagai riwayat.
3. **review** hanya mengizinkan pemesan setelah pekerjaan selesai. Kunci unik booking_id membatasi satu ulasan per pesanan. Pemilik dapat mengedit atau menghapus ulasan yang masih tampil. Penghapusan menyimpan penanda deleted_at agar pesanan yang sama tidak dapat diulas ulang.

Untuk menunjukkan perubahan rata-rata yang lebih jelas, ulangi demo dengan tiga bintang. Enam ulasan awal Dedi bernilai total 29. Setelah ditambah nilai 3, rata-rata menjadi 32 ÷ 7 atau 4,6. Jika ulasan tersebut disembunyikan, rata-rata kembali menjadi 29 ÷ 6 atau 4,8.

## Uji tambahan saat ditanya

- Coba akses /admin dengan akun Rina. Aplikasi kembali ke dasbor dan menampilkan pesan pembatasan.
- Buat dua permintaan pada jadwal yang sama. Terima yang pertama, lalu periksa penolakan sistem saat menerima yang kedua.
- Ubah tarif Dedi setelah Rina mengirim permintaan. Nominal pesanan lama tetap.
- Tunjukkan CRUD kategori dengan membuat kategori sementara, menambahkan keahlian dan mencoba menghapus kategori berisi keahlian. Nonaktifkan kategori yang masih terkait data lain.
