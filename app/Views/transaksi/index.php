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
                    <th>Item Dibeli</th>
                    <th class="text-center">Metode</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Dibayar</th>
                    <th class="pe-3 text-end">Kembalian</th>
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
                        <td class="fw-semibold">
                            <?= esc($t['daftar_item']); ?>
                            <br><small class="text-muted"><?= $t['total_item']; ?> jenis produk</small>
                        </td>
                        <td class="text-center">
                            <?php if ($t['metode_pembayaran'] === 'qris') : ?>
                                <span class="badge rounded-pill text-bg-info"><i class="bi bi-qr-code me-1"></i>QRIS</span>
                            <?php else : ?>
                                <span class="badge rounded-pill text-bg-secondary"><i class="bi bi-cash-coin me-1"></i>Tunai</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end fw-semibold text-success">
                            Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?>
                        </td>
                        <td class="text-end">
                            Rp <?= number_format($t['uang_bayar'], 0, ',', '.'); ?>
                        </td>
                        <td class="pe-3 text-end">
                            Rp <?= number_format($t['kembalian'], 0, ',', '.'); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($transaksi)) : ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
