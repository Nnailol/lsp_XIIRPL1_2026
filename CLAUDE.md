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

## Modul Produk
- Validasi server-side ada di `$validationRules` pada `ProdukModel` (field wajib, `harga`/`stok` tidak boleh negatif, `kode_produk` unik). `Produk::save()`/`update()` mengecek hasil `save()` dan menampilkan pesan error via flashdata `error` + `old()` di form jika gagal.
- `Produk::edit()`, `update()`, `delete()` mengecek dulu apakah produk ditemukan sebelum lanjut, supaya tidak error kalau ID tidak ada.
- Unique key `uq_produk_kode_produk` pada kolom `kode_produk` dibuat lewat migration `2026-12-31-040000_ProdukKodeUnik` (sebelumnya hanya ada di database, tidak di migration — sudah disamakan).

## Masalah yang diketahui (belum diperbaiki)
1. Belum ada login/autentikasi sama sekali — semua URL bisa diakses siapa saja yang tahu alamatnya.
2. Belum ada foreign key constraint di level database antar tabel.

## Sudah diperbaiki
- Filter CSRF kini aktif di `app/Config/Filters.php` (sebelumnya di-comment walau form sudah memakai `csrf_field()`).
- Nama dan kode produk di semua halaman (Produk, Laporan, Transaksi) sudah ditampilkan lewat `esc()`.
- Input di modul Produk sudah divalidasi di server (lihat bagian "Modul Produk" di atas).

## Aturan kerja
- Jangan push ke `main` tanpa izin pemilik.
- Jangan commit `.env`, password, atau kunci.
- Ubah struktur tabel lewat migration baru.
