Product Requirement Document (PRD)
Sistem Informasi Penjualan Kambing Berbasis Web
Versi: 1.0
Mata Kuliah: Proyek Pengembangan Sistem Informasi (6 SKS)
Tech Stack: Laravel, Tailwind CSS, MySQL (phpMyAdmin)
1. Pendahuluan
Dokumen ini menjelaskan spesifikasi kebutuhan produk untuk pengembangan Sistem Informasi
Penjualan Kambing. Sistem ini dirancang sebagai toko tunggal (single shop) di mana penjual
bertindak langsung sebagai administrator utama. Sistem ini harus mendukung tampilan yang
responsif agar optimal saat diakses melalui perangkat mobile (handphone).
1.1 Tujuan Proyek
● Membangun platform digital yang memudahkan penjual dalam mengelola stok kambing
dan mencatat transaksi.
● Memberikan kemudahan bagi pembeli untuk melihat katalog kambing, melakukan
pemesanan, dan memilih metode pembayaran (Cash atau Transfer Manual).
● Memenuhi standar akademik bobot 6 SKS dengan mengimplementasikan alur transaksi
yang lengkap dan aman.
2. Karakteristik Pengguna (Aktor)
Sistem ini memiliki dua peran pengguna utama dengan hak akses yang berbeda:
Peran (Role) Deskripsi Hak Akses
Admin / Penjual Memiliki akses penuh ke panel admin untuk
mengelola data kambing, foto, memvalidasi
pembayaran transfer, mengubah status
pemesanan, dan melihat laporan penjualan.
Pembeli Dapat mengakses halaman katalog, mencari
kambing, melakukan pembuatan akun,
memesan kambing, memilih metode
pembayaran, serta mengunggah bukti
transfer jika memilih pembayaran via transfer.

3. Spesifikasi Fitur Utama
3.1 Autentikasi & Manajemen Pengguna
● Registrasi & Login Pembeli: Pembeli harus membuat akun menggunakan email dan
password untuk melakukan transaksi.
● Login Admin: Halaman login khusus untuk Admin/Penjual guna masuk ke dasbor
pengelolaan.
3.2 Manajemen Data & Foto Kambing (Sisi Admin)
● CRUD Data Kambing: Tambah, lihat, ubah, dan hapus data kambing (Jenis, Berat/Bobot,
Umur, Harga, Status Ketersediaan).
● Upload Foto: Manajemen galeri foto untuk setiap kambing yang dipasarkan.
3.3 Katalog & Pencarian (Sisi Pembeli)
● Katalog Responsif: Tampilan grid daftar kambing yang menyesuaikan dengan layar
handphone.
● Fitur Filter & Pencarian: Pembeli dapat mencari kambing berdasarkan jenis, rentang
harga, atau bobot kambing.
3.4 Alur Pemesanan & Pembayaran (Core Sistem)
Sistem mengakomodasi dua metode pembayaran dengan mekanisme alur status sebagai
berikut:
Metode Pembayaran Alur Kerja Sistem
Metode Cash (COD / Ambil di Tempat) Pembeli memilih opsi Cash → Status
Pesanan menjadi "Menunggu
Diambil/Dikirim" → Pembeli membayar
langsung ke penjual secara fisik → Admin
mengubah status secara manual menjadi
"Selesai".

Metode Transfer Manual Pembeli memilih opsi Transfer → Status
Pesanan menjadi "Menunggu Pembayaran"
→ Pembeli mentransfer ke rekening bank
admin dan mengunggah foto bukti transfer →
Status berubah menjadi "Menunggu Validasi"
→ Admin memeriksa rekening dan
memvalidasi gambar bukti di panel admin →
Admin mengubah status menjadi

Metode Pembayaran Alur Kerja Sistem
"Lunas/Selesai".

3.5 Modul Laporan (Sisi Admin)
● Laporan Penjualan: Rekapitulasi transaksi yang sukses (berstatus Selesai/Lunas)
berdasarkan rentang waktu tertentu.
● Cetak Cetak/Eksport: Fitur sederhana untuk mencetak halaman laporan ke format PDF
atau print ramah browser.
4. Kebutuhan Non-Fungsional & Desain Sistem
● Responsivitas UI: Antarmuka wajib dikembangkan menggunakan Tailwind CSS dengan
pendekatan Mobile-First Design agar navigasi di handphone terasa mulus dan intuitif.
● Keamanan: Implementasi proteksi bawaan Laravel (CSRF Token, enkripsi password
dengan bcrypt, dan Middleware auth untuk memisahkan hak akses halaman admin dan
pembeli).
● Penyimpanan Data: Database MySQL dikelola melalui phpMyAdmin dengan relasi tabel
yang terindeks secara baik demi menjaga integritas data transaksi.
5. Skema Dasar Database (MySQL)
Untuk mendukung fitur di atas, berikut adalah tabel minimal yang perlu diimplementasikan:
1. users: Menyimpan data kredensial (id, nama, email, password, role [admin/pembeli]).
2. kambing: Menyimpan data komoditas (id, jenis, berat, umur, harga, foto, status
[tersedia/terjual]).
3. pesanan: Menyimpan ringkasan transaksi (id, user_id, tanggal_pesan, total_harga,
metode_pembayaran [cash/transfer], status_pesanan).
4. pembayaran_transfer: Menyimpan data bukti transfer (id, pesanan_id, foto_bukti,
tanggal_upload).
