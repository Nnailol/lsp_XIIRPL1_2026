<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TransaksiMultiItem extends Migration
{
    public function up()
    {
        // 1. Tabel baru untuk menyimpan rincian item per transaksi (mendukung multi item)
        $this->forge->addField([
            'id_detail' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            // Relasi ke header transaksi
            'id_transaksi' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            // Relasi ke produk yang dibeli
            'id_produk' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'jumlah' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],

            // Harga satuan disimpan terpisah (snapshot harga saat transaksi)
            'harga_satuan' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],

            'subtotal' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_detail', true);
        $this->forge->addKey('id_transaksi');
        $this->forge->createTable('transaksi_detail');

        // 2. Pindahkan data transaksi lama (satu produk per baris) ke transaksi_detail
        //    supaya riwayat transaksi yang sudah ada tidak hilang.
        $this->db->query('
            INSERT INTO transaksi_detail (id_transaksi, id_produk, jumlah, harga_satuan, subtotal, created_at)
            SELECT id_transaksi, id_produk, jumlah,
                   CASE WHEN jumlah > 0 THEN ROUND(total_harga / jumlah) ELSE total_harga END,
                   total_harga, created_at
            FROM transaksi
        ');

        // 3. Ubah tabel transaksi menjadi tabel header saja (tidak lagi satu produk per baris)
        $this->forge->dropColumn('transaksi', ['id_produk', 'jumlah']);

        $this->forge->addColumn('transaksi', [
            'metode_pembayaran' => [
                'type'       => 'ENUM',
                'constraint' => ['tunai', 'qris'],
                'default'    => 'tunai',
                'after'      => 'id_transaksi',
            ],
            'uang_bayar' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'total_harga',
            ],
            'kembalian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'uang_bayar',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('transaksi', ['metode_pembayaran', 'uang_bayar', 'kembalian']);

        $this->forge->addColumn('transaksi', [
            'id_produk' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'id_transaksi',
            ],
            'jumlah' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'id_produk',
            ],
        ]);

        // Ambil item pertama tiap transaksi sebagai data lama
        // (jika satu transaksi punya lebih dari satu item, sisanya akan hilang saat rollback).
        $this->db->query('
            UPDATE transaksi t
            JOIN (
                SELECT id_transaksi, MIN(id_detail) as id_detail_pertama
                FROM transaksi_detail
                GROUP BY id_transaksi
            ) first ON first.id_transaksi = t.id_transaksi
            JOIN transaksi_detail d ON d.id_detail = first.id_detail_pertama
            SET t.id_produk = d.id_produk, t.jumlah = d.jumlah
        ');

        $this->forge->dropTable('transaksi_detail');
    }
}
