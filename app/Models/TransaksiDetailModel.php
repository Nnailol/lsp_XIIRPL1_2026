<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiDetailModel extends Model
{
    protected $table            = 'transaksi_detail';
    protected $primaryKey       = 'id_detail';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_transaksi',
        'id_produk',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = false;

    // Rincian item untuk satu transaksi, lengkap dengan nama & kode produk.
    public function getDetailByTransaksi(int $idTransaksi)
    {
        return $this->db->table('transaksi_detail')
            ->select('transaksi_detail.*, produk.nama_produk, produk.kode_produk')
            ->join('produk', 'produk.id_produk = transaksi_detail.id_produk')
            ->where('transaksi_detail.id_transaksi', $idTransaksi)
            ->get()
            ->getResultArray();
    }
}
