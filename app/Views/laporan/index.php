<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Judul dan tombol cetak -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0 text-maroon">Laporan Stok & Aset</h2>
    <a href="/laporan/cetak_produk" target="_blank" class="btn btn-maroon fw-medium shadow-sm rounded-4">Cetak Laporan (Print / PDF)</a>
</div>

<!-- Tabel laporan -->
<div class="card shadow rounded-5">
    <div class="table-responsive rounded-5">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-danger">
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th class="text-center">Stok</th>
                    <th>Nilai Aset (Harga x Stok)</th>
                </tr>
            </thead>

            <tbody class="table-white">
                <?php
                // hitung subtotal dan total keseluruhan
                $i = 1;
                $grand_total = 0;

                foreach ($produk as $p) :
                    $subtotal = $p['harga'] * $p['stok'];
                    $grand_total += $subtotal;
                ?>
                    <tr>
                        <td class="text-center"><?= $i++; ?></td>
                        <td><?= esc($p['kode_produk']); ?></td>
                        <td><?= esc($p['nama_produk']); ?></td>
                        <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center"><?= $p['stok']; ?></td>
                        <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="5" class="text-end">Total Nilai Aset Keseluruhan:</td>
                    <td>Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
