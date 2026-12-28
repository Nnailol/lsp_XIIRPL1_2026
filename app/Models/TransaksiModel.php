<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id_transaksi';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'metode_pembayaran',
        'total_harga',
        'uang_bayar',
        'kembalian',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Riwayat transaksi (header) beserta ringkasan nama produk & jumlah item,
    // digabung dari tabel transaksi_detail supaya tetap 1 baris per transaksi.
    public function getTransaksiLengkap()
    {
        return $this->db->table('transaksi')
            ->select("
                transaksi.*,
                COUNT(transaksi_detail.id_detail) as total_item,
                GROUP_CONCAT(
                    CONCAT(produk.nama_produk, ' x', transaksi_detail.jumlah)
                    SEPARATOR ', '
                ) as daftar_item
            ")
            ->join('transaksi_detail', 'transaksi_detail.id_transaksi = transaksi.id_transaksi')
            ->join('produk', 'produk.id_produk = transaksi_detail.id_produk')
            ->groupBy('transaksi.id_transaksi')
            ->orderBy('transaksi.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}
