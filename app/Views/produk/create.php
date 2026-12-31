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

        <!-- Form tambah produk -->
        <div class="card shadow border-1">
            <div class="card-header bg-maroon text-pink fw-medium">
                <i class="bi bi-plus-circle me-2"></i>Form Tambah Produk
            </div>

            <form action="/produk/save" method="post" >
                <?= csrf_field(); ?>

                <div class="card-body bg-white">
                    <div class="row">
                        <div class="col-md-4 mb-3 text-maroon">
                            <label for="kode_produk" class="form-label fw-medium">Kode Produk</label>
                            <div class="input-group">
                                <span class="input-group-text bg-maroon text-pink"><i class="bi bi-upc"></i></span>
                                <input type="text" class="form-control text-muted" id="kode_produk" name="kode_produk" value="<?= old('kode_produk'); ?>" required autofocus>
                            </div>
                        </div>

                        <div class="col-md-8 mb-3 text-maroon">
                            <label for="nama_produk" class="form-label fw-medium">Nama Produk</label>
                            <div class="input-group">
                                <span class="input-group-text text-pink bg-maroon"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control text-muted" id="nama_produk" name="nama_produk" value="<?= old('nama_produk'); ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 text-maroon">
                            <label for="harga" class="form-label fw-medium">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text text-pink bg-maroon">Rp</span>
                                <input type="number" class="form-control text-muted" id="harga" name="harga" min="0" value="<?= old('harga'); ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3 text-maroon">
                            <label for="stok" class="form-label fw-medium">Stok</label>
                            <div class="input-group">
                                <span class="input-group-text bg-maroon text-pink"><i class="bi bi-boxes"></i></span>
                                <input type="number" class="form-control text-muted" id="stok" name="stok" min="0" value="<?= old('stok'); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="/produk" class="btn btn-pink border-0 rounded-4 fw-medium shadow-sm">Kembali</a>
                    <button type="submit" class="btn btn-maroon border-0 rounded-4 fw-medium shadow-sm">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
