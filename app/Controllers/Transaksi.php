<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\TransaksiDetailModel;
use App\Models\ProdukModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $transaksiDetailModel;
    protected $produkModel;

    public function __construct()
    {
        $this->transaksiModel       = new TransaksiModel();
        $this->transaksiDetailModel = new TransaksiDetailModel();
        $this->produkModel          = new ProdukModel();
    }

    // Menampilkan riwayat transaksi
    public function index()
    {
        $data = [
            'title'     => 'Riwayat Transaksi & Kasir',
            'transaksi' => $this->transaksiModel->getTransaksiLengkap()
        ];

        return view('transaksi/index', $data);
    }

    // Menampilkan form kasir
    public function create()
    {
        $data = [
            'title' => 'Kasir - Transaksi Baru',

            // Mengambil data produk yang stoknya lebih dari 0 untuk dipilih di keranjang
            'produk' => $this->produkModel->where('stok >', 0)->findAll()
        ];

        return view('transaksi/create', $data);
    }

    // Memproses penyimpanan transaksi multi-item dan potong stok
    public function save()
    {
        $idProdukList = $this->request->getVar('id_produk');
        $jumlahList   = $this->request->getVar('jumlah');
        $metode       = $this->request->getVar('metode_pembayaran');
        $uangBayar    = (int) $this->request->getVar('uang_bayar');

        // 1. Keranjang tidak boleh kosong
        if (empty($idProdukList) || ! is_array($idProdukList)) {
            session()->setFlashdata('error', 'Keranjang masih kosong. Tambahkan minimal satu produk.');
            return redirect()->back();
        }

        // 2. Metode pembayaran harus salah satu dari tunai/qris
        if (! in_array($metode, ['tunai', 'qris'], true)) {
            session()->setFlashdata('error', 'Metode pembayaran tidak valid.');
            return redirect()->back();
        }

        // 3. Gabungkan jumlah per produk (jika produk yang sama ditambahkan lebih dari sekali)
        $keranjang = [];

        foreach ($idProdukList as $i => $idProduk) {
            $idProduk = (int) $idProduk;
            $jumlah   = (int) ($jumlahList[$i] ?? 0);

            if ($idProduk <= 0 || $jumlah <= 0) {
                session()->setFlashdata('error', 'Jumlah beli setiap produk harus lebih dari 0.');
                return redirect()->back();
            }

            $keranjang[$idProduk] = ($keranjang[$idProduk] ?? 0) + $jumlah;
        }

        // 4. Validasi tiap produk: harus ada & stok mencukupi, sambil hitung total
        $itemTersimpan = [];
        $totalHarga    = 0;

        foreach ($keranjang as $idProduk => $jumlah) {
            $produk = $this->produkModel->find($idProduk);

            if (! $produk) {
                session()->setFlashdata('error', 'Salah satu produk tidak ditemukan.');
                return redirect()->back();
            }

            if ($produk['stok'] < $jumlah) {
                session()->setFlashdata(
                    'error',
                    'Stok "' . $produk['nama_produk'] . '" tidak mencukupi (sisa stok: ' . $produk['stok'] . ').'
                );
                return redirect()->back();
            }

            $subtotal = $produk['harga'] * $jumlah;
            $totalHarga += $subtotal;

            $itemTersimpan[] = [
                'id_produk'    => $idProduk,
                'jumlah'       => $jumlah,
                'harga_satuan' => $produk['harga'],
                'subtotal'     => $subtotal,
                'stok_sisa'    => $produk['stok'] - $jumlah,
            ];
        }

        // 5. Hitung uang bayar & kembalian sesuai metode pembayaran
        if ($metode === 'tunai') {
            if ($uangBayar < $totalHarga) {
                session()->setFlashdata('error', 'Uang yang dibayarkan kurang! Sisa kurang Rp ' . number_format($totalHarga - $uangBayar, 0, ',', '.'));
                return redirect()->back();
            }

            $kembalian = $uangBayar - $totalHarga;
        } else {
            // QRIS dianggap dibayar pas sesuai total, tidak ada kembalian
            $uangBayar = $totalHarga;
            $kembalian = 0;
        }

        // 6. Simpan transaksi (header + detail) dan potong stok dalam satu database transaction
        $db = db_connect();
        $db->transStart();

        $idTransaksi = $this->transaksiModel->insert([
            'metode_pembayaran' => $metode,
            'total_harga'       => $totalHarga,
            'uang_bayar'        => $uangBayar,
            'kembalian'         => $kembalian,
        ], true);

        foreach ($itemTersimpan as $item) {
            $this->transaksiDetailModel->insert([
                'id_transaksi' => $idTransaksi,
                'id_produk'    => $item['id_produk'],
                'jumlah'       => $item['jumlah'],
                'harga_satuan' => $item['harga_satuan'],
                'subtotal'     => $item['subtotal'],
            ]);

            $this->produkModel->update($item['id_produk'], ['stok' => $item['stok_sisa']]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Transaksi gagal disimpan, silakan coba lagi.');
            return redirect()->back();
        }

        $pesan = $metode === 'tunai'
            ? 'Transaksi berhasil disimpan. Kembalian: Rp ' . number_format($kembalian, 0, ',', '.')
            : 'Transaksi berhasil disimpan via QRIS.';

        session()->setFlashdata('pesan', $pesan);

        return redirect()->to('/transaksi');
    }
}
