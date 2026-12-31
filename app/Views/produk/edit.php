<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Pesan error dari validasi server -->
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger d-flex align-items-center rounded-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= esc(session()->getFlashdata('error')); ?>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-lg-8">

        <!-- Form ubah produk -->
        <div class="card shadow border">
            <div class="card-header bg-pink fw-medium text-maroon">
                <i class="bi bi-pencil-square me-2"></i>Form Ubah Data Produk
            </div>

            <form action="/produk/update/<?= $produk['id_produk']; ?>" method="post">
                <?= csrf_field(); ?>

                <div class="card-body text-maroon fw-medium">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="kode_produk" class="form-label">Kode Produk</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink text-maroon"><i class="bi bi-upc"></i></span>
                                <input type="text" class="form-control text-muted" id="kode_produk" name="kode_produk"
                                    value="<?= old('kode_produk', esc($produk['kode_produk'])); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink text-maroon"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control text-muted" id="nama_produk" name="nama_produk"
                                    value="<?= old('nama_produk', esc($produk['nama_produk'])); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink text-maroon">Rp</span>
                                <input type="number" class="form-control text-muted" id="harga" name="harga" min="0"
                                    value="<?= old('harga', esc((string) $produk['harga'])); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <div class="input-group">
                                <span class="input-group-text bg-pink text-maroon"><i class="bi bi-boxes"></i></span>
                                <input type="number" class="form-control text-muted" id="stok" name="stok" min="0"
                                    value="<?= old('stok', esc((string) $produk['stok'])); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="/produk" class="btn btn-maroon fw-medium border-0 rounded-4 shadow-sm">Kembali</a>
                    <button type="submit" class="btn btn-pink fw-medium border-0 rounded-4 shadow-sm">
                        <i class="bi bi-check-lg me-1"></i>Ubah Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
