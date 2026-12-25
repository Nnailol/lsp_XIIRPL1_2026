<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Judul dan tombol transaksi baru -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0 text-maroon">Riwayat Transaksi</h4>
        <small class="text-muted">Daftar penjualan yang sudah tercatat.</small>
    </div>
    <a href="/transaksi/create" class="btn btn-pink fw-medium shadow-sm rounded-4">
        <i class="bi bi-cart3 me-1"></i>Transaksi Baru
    </a>
</div>

<!-- Pesan sukses -->
<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-success d-flex align-items-center rounded-5" role="alert" data-auto-dismiss>
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= session()->getFlashdata('pesan'); ?>
    </div>
<?php endif; ?>

<!-- Tabel transaksi -->
<div class="card shadow border-0 rounded-5">
    <div class="table-responsive rounded-5">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-danger">
                <tr>
                    <th class="ps-3 text-center">No</th>
                    <th>Waktu Transaksi</th>
                    <th>Nama Produk</th>
                    <th class="text-center">Jumlah Beli</th>
                    <th class="pe-3 text-start">Total Harga</th>
                </tr>
            </thead>

            <tbody class="table-white">
                <?php $i = 1; foreach ($transaksi as $t) : ?>
                    <tr>
                        <td class="ps-3 text-center"><?= $i++; ?></td>
                        <td>
                            <i class="bi bi-clock me-1"></i>
                            <?= date('d-m-Y H:i', strtotime($t['created_at'])); ?>
                        </td>
                        <td class="fw-semibold"><?= $t['nama_produk']; ?></td>
                        <td class="text-center"><span class="badge text-bg-secondary"><?= $t['jumlah']; ?></span></td>
                        <td class="text-start pe-3 fw-semibold text-success">
                            Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($transaksi)) : ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
