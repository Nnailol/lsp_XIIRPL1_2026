<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Pesan error -->
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= session()->getFlashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-7">

        <!-- Form transaksi -->
        <div class="card shadow-sm border">
            <div class="card-header bg-pink text-maroon fw-medium">
                <i class="bi bi-cart-check me-2"></i>Kasir - Transaksi Baru
            </div>

            <form action="/transaksi/save" method="post">
                <?= csrf_field(); ?>

                <div class="card-body text-maroon fw-medium">
                    <div class="mb-3">
                        <label for="id_produk" class="form-label">Pilih Produk</label>

                        <select class="form-select text-muted" id="id_produk" name="id_produk" required>
                            <option value="" data-harga="0" data-stok="0">-- Pilih Produk --</option>

                            <?php foreach ($produk as $p) : ?>
                                <option
                                    value="<?= $p['id_produk']; ?>"
                                    data-harga="<?= $p['harga']; ?>"
                                    data-stok="<?= $p['stok']; ?>"
                                >
                                    <?= $p['nama_produk']; ?>
                                    (Stok: <?= $p['stok']; ?> | Harga: Rp <?= number_format($p['harga'], 0, ',', '.'); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah Beli</label>
                        <div class="input-group">
                            <span class="input-group-text text-maroon bg-pink"><i class="bi bi-123"></i></span>
                            <input type="number" class="form-control text-muted" id="jumlah" name="jumlah" min="1" required>
                        </div>
                    </div>

                    <div class="alert alert-success py-2 mb-0 d-flex justify-content-between align-items-center text-success-emphasis rounded-4">
                        <span>Estimasi Total Bayar:</span>
                        <strong id="tampil_total">Rp 0</strong>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="/transaksi" class="btn btn-maroon rounded-4 border-0 fw-medium shadow-sm">Kembali</a>
                    <button type="submit" class="btn btn-pink border-0 fw-medium shadow-sm rounded-4">
                        <i class="bi bi-wallet2 me-1"></i>Proses Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        function hitungTotal() {
            let harga = $('#id_produk option:selected').data('harga') || 0;
            let stok  = $('#id_produk option:selected').data('stok') || 0;
            let jumlah = parseInt($('#jumlah').val()) || 0;

            $('#jumlah').attr('max', stok);

            let total = harga * jumlah;
            $('#tampil_total').text('Rp ' + total.toLocaleString('id-ID'));
        }

        $('#id_produk').on('change', hitungTotal);
        $('#jumlah').on('keyup change', hitungTotal);
    });
</script>
<?= $this->endSection() ?>