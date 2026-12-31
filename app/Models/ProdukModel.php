<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id_produk';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    // Field yang diizinkan untuk diisi (mass assignment)
    protected $allowedFields = [
        'kode_produk',
        'nama_produk',
        'harga',
        'stok'
    ];

    // Aktifkan timestamp otomatis
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi server-side: mencegah harga/stok negatif, field kosong,
    // dan kode_produk ganda (sesuai unique key di database).
    protected $validationRules = [
        // id_produk hanya terisi saat update (dikirim dari controller untuk
        // keperluan placeholder {id_produk} di rule kode_produk di bawah).
        'id_produk'   => 'permit_empty|is_natural_no_zero',
        'kode_produk' => 'required|max_length[50]|is_unique[produk.kode_produk,id_produk,{id_produk}]',
        'nama_produk' => 'required|max_length[100]',
        'harga'       => 'required|integer|greater_than_equal_to[0]',
        'stok'        => 'required|integer|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'kode_produk' => [
            'required'   => 'Kode produk wajib diisi.',
            'is_unique'  => 'Kode produk sudah dipakai produk lain.',
        ],
        'nama_produk' => [
            'required' => 'Nama produk wajib diisi.',
        ],
        'harga' => [
            'required'             => 'Harga wajib diisi.',
            'integer'              => 'Harga harus berupa angka bulat.',
            'greater_than_equal_to' => 'Harga tidak boleh negatif.',
        ],
        'stok' => [
            'required'             => 'Stok wajib diisi.',
            'integer'              => 'Stok harus berupa angka bulat.',
            'greater_than_equal_to' => 'Stok tidak boleh negatif.',
        ],
    ];
}