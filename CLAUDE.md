# CLAUDE.md

## Tentang proyek
Aplikasi manajemen toko "Hunbag": dashboard, kelola produk dan stok, kasir/transaksi, serta laporan cetak.
Teknologi: PHP 8.2+, CodeIgniter 4.7, MySQL (MySQLi), Bootstrap 5.3 dan jQuery 3.7 dari CDN.

## Menjalankan
1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu isi pengaturan database.
3. Buat database kosong di MySQL.
4. `php spark migrate`
5. `php spark serve`, lalu buka http://localhost:8080

Tes: `composer test` (isinya masih tes contoh bawaan CodeIgniter).

## Struktur
- `app/Config/Routes.php`: daftar URL
- `app/Controllers/`: `Dashboard`, `Produk`, `Transaksi`, `Laporan`
- `app/Models/`: `ProdukModel`, `TransaksiModel`
- `app/Views/`: tampilan per fitur; kerangka di `layout/template.php`
- `app/Database/Migrations/`: tabel `produk` dan `transaksi`

## Data
- `produk`: `id_produk`, `kode_produk`, `nama_produk`, `harga`, `stok`
- `transaksi`: `id_transaksi`, `id_produk`, `jumlah`, `total_harga` (satu produk per transaksi)
- Belum ada foreign key; menghapus produk membuat transaksinya hilang dari riwayat (karena JOIN).

## Gaya
- Teks antarmuka dan komentar berbahasa Indonesia.
- Warna: marun `#5a4741`, pink `#f6c7b5`, latar `#fff1ea`.

## Masalah yang diketahui (belum diperbaiki)
1. Filter CSRF belum aktif di `app/Config/Filters.php`, walaupun form sudah memakai `csrf_field()`.
2. Nama dan kode produk ditampilkan tanpa `esc()` (risiko XSS).
3. Input produk dan transaksi belum divalidasi di server; jumlah beli negatif bisa menambah stok.
4. `Transaksi::save` tidak memakai database transaction dan tidak menangani produk yang tidak ditemukan.
5. Belum ada login.

## Aturan kerja
- Jangan push ke `main` tanpa izin pemilik.
- Jangan commit `.env`, password, atau kunci.
- Ubah struktur tabel lewat migration baru.
