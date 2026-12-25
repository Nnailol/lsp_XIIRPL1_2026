<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Banner selamat datang -->
<div class="card bg-white shadow border-0 rounded-5 mb-4">
    <div class="card-body p-4">
        <h3 class="mb-1 fw-bolder text-maroon">Website Retail Management System <span class="fw-bold font-monospace  text-pink">Hunbag.</span></h3>
        <p class="mb-4 text-muted">Hitung & Catat Transaksi.</p>
        <a href="/transaksi/create" class="btn btn-pink fw-medium shadow-sm border-0 rounded-4 me-1">
            <i class="bi bi-cart3 me-1"></i>Transaksi Baru
        </a>
        <a href="/produk/create" class="btn btn-maroon shadow-sm border-0 fw-medium rounded-4 me-1">
            <i class="bi bi-plus-lg me-1"></i>Tambah Produk
        </a>
    </div>
</div>

<div class="row">
    <!-- Total produk -->
    <div class="col-md-4 mb-4">
        <div class="card rounded-5 h-100 border-0 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="bg-maroon text-pink rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-handbag mb-1 fs-3"></i>
                </div>
                <div class="text-maroon fw-medium">
                    <small>Total Item (Series)</small>
                    <h3 class="mb-0"><?= $total_produk; ?></h3>
                    <a href="/produk" class="small text-decoration-none text-danger-emphasis">Lihat detail</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total stok -->
    <div class="col-md-4 mb-4">
        <div class="card rounded-5 h-100 border-0 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="bg-maroon text-pink rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-clipboard2-check fs-3"></i>
                </div>
                <div class="text-marron fw-medium">
                    <small>Total Stok Yang Tersedia</small>
                    <h3 class="mb-0"><?= $total_stok; ?></h3>
                    <a href="/laporan" class="small text-decoration-none text-danger-emphasis">Lihat laporan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Estimasi aset -->
    <div class="col-md-4 mb-4">
        <div class="card rounded-5 h-100 border-0 shadow">
            <div class="card-body d-flex align-items-center">
                <div class="bg-maroon text-pink rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 56px; height: 56px;">
                    <i class="bi bi-cash-coin pt-2 fs-3"></i>
                </div>
                <div class="text-maroon fw-medium">
                    <small>Estimasi Nilai Aset</small>
                    <h3 class="mb-0">Rp <?= number_format($total_aset, 0, ',', '.'); ?></h3>
                    <small class="text-muted">Harga x stok seluruh barang</small>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
