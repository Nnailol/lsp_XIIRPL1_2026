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
- `app/Models/`: `ProdukModel`, `TransaksiModel` (header), `TransaksiDetailModel` (rincian item)
- `app/Views/`: tampilan per fitur; kerangka di `layout/template.php`
- `app/Database/Migrations/`: tabel `produk`, `transaksi`, dan `transaksi_detail`

## Data
- `produk`: `id_produk`, `kode_produk`, `nama_produk`, `harga`, `stok`
- `transaksi` (header): `id_transaksi`, `metode_pembayaran` (`tunai`/`qris`), `total_harga`, `uang_bayar`, `kembalian`
- `transaksi_detail` (rincian item, mendukung multi-item per transaksi): `id_detail`, `id_transaksi`, `id_produk`, `jumlah`, `harga_satuan`, `subtotal`
- Belum ada foreign key constraint di level database; menghapus produk membuat item transaksinya hilang dari riwayat (karena JOIN).

## Kasir / Transaksi
- `/transaksi/create`: form kasir dengan keranjang multi-item (JS membangun `id_produk[]` & `jumlah[]` sebelum submit).
- Metode pembayaran: **tunai** (input "uang diterima", kembalian dihitung otomatis, ditolak jika kurang) atau **qris** (dianggap pas, tanpa kembalian).
- `Transaksi::save` memvalidasi di server (keranjang tidak kosong, jumlah > 0, stok cukup, uang tunai cukup) dan membungkus insert header+detail serta pengurangan stok dalam satu database transaction.
- Alert sukses/gagal memakai flashdata (`pesan` di `/transaksi`, `error` di `/transaksi/create`), konsisten dengan pola yang sudah ada.

## Gaya
- Teks antarmuka dan komentar berbahasa Indonesia.
- Warna: marun `#5a4741`, pink `#f6c7b5`, latar `#fff1ea`.

## Masalah yang diketahui (belum diperbaiki)
1. Filter CSRF belum aktif di `app/Config/Filters.php`, walaupun form sudah memakai `csrf_field()`.
2. Nama dan kode produk di beberapa halaman lama (Produk, Laporan) masih ditampilkan tanpa `esc()` (risiko XSS). View transaksi yang baru sudah memakai `esc()`.
3. Input di modul Produk belum divalidasi di server.
4. Belum ada login.

## Aturan kerja
- Jangan push ke `main` tanpa izin pemilik.
- Jangan commit `.env`, password, atau kunci.
- Ubah struktur tabel lewat migration baru.
