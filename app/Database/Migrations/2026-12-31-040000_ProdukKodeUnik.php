<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProdukKodeUnik extends Migration
{
    // Nama unique key disamakan dengan yang sudah ada di database produksi,
    // supaya tidak membuat index kedua yang berbeda nama untuk constraint yang sama.
    private string $keyName = 'uq_produk_kode_produk';

    public function up()
    {
        // Database yang sudah lama jalan (dibuat sebelum migration ini ada)
        // mungkin sudah punya unique key ini dari perubahan manual sebelumnya.
        // Migration ini dibuat supaya instalasi baru (migrate dari nol) juga
        // mendapatkan constraint yang sama, tanpa menduplikasi di yang sudah ada.
        if ($this->keyExists()) {
            return;
        }

        $this->db->query(
            'ALTER TABLE `produk` ADD UNIQUE KEY `' . $this->keyName . '` (`kode_produk`)'
        );
    }

    public function down()
    {
        if (! $this->keyExists()) {
            return;
        }

        $this->db->query('ALTER TABLE `produk` DROP INDEX `' . $this->keyName . '`');
    }

    private function keyExists(): bool
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS jumlah
             FROM information_schema.STATISTICS
             WHERE table_schema = DATABASE()
               AND table_name = "produk"
               AND index_name = ?',
            [$this->keyName]
        )->getRow();

        return $row !== null && (int) $row->jumlah > 0;
    }
}
