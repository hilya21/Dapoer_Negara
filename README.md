# Toko Online Dapoer Negara

Aplikasi toko online sederhana berbasis **PHP dan MySQL**, dibuat sebagai proyek UAS Pemrograman Website Lanjutan . Pengguna dapat mendaftar, login, memilih barang, memasukkannya ke keranjang, dan melakukan transaksi. Admin dapat mengelola data barang dan pengguna.

## Fitur

**Pengguna**
- Registrasi dan login
- Melihat daftar barang
- Memilih barang ke keranjang
- Melakukan transaksi

**Admin**
- Mengelola data barang (tambah, ubah, hapus)
- Mengelola data pengguna

## Teknologi
- PHP dan MySQL
- HTML dan CSS
- XAMPP (Apache dan MySQL) untuk lingkungan lokal

## Struktur proyek
- `ADMIN/` : halaman admin (data barang dan pengguna)
- `TRANSAKSI/` : pemilihan barang dan transaksi
- `database/` : file SQL (struktur tabel dan data barang)
- `index.php` (login), `register.php`, `beranda.php`, `tentang.php`, `koneksi.php`

## Cara menjalankan
1. Install **XAMPP**, lalu jalankan **Apache** dan **MySQL**.
2. Salin folder proyek ini ke `C:\xampp\htdocs\`.
3. Buka **phpMyAdmin**, buat database bernama `hilya_80`, lalu impor `database/hilya_80.sql`.
4. Buka `http://localhost/NAMA_FOLDER/index.php` (sesuaikan dengan nama folder yang kamu pakai di `htdocs`).

## Catatan akun
- Akun pengguna dibuat lewat halaman **Registrasi**.
- Akun admin demo tertulis di kode untuk keperluan tugas: username `admin`, password `admin`.

## Catatan pengembangan
- Password masih disimpan apa adanya dan ditampilkan di halaman admin karena ini proyek tugas. Pengembangan berikutnya: memakai `password_hash()` dan tidak menampilkan password.
- Akun admin sebaiknya dipindah ke tabel database, bukan ditulis di kode.
- File SQL hanya berisi struktur tabel dan data barang. Data pengguna dan transaksi tidak disertakan demi privasi.
