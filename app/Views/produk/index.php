<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Judul dan tombol tambah -->
<div class="d-flex justify-content-between align-items-center mb-3 produk-header">
    <div>
        <h4 class="mb-0 text-maroon">Data Semua Item & Stok</h4>
        <small class="text-muted">Kelola data Produk yang dijual.</small>
    </div>
    <a href="/produk/create" class="btn btn-maroon fw-medium border-0 shadow-sm rounded-4">
        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
    </a>
</div>

<!-- Pesan sukses -->
<?php if (session()->getFlashdata('pesan')) : ?>
    <div class="alert alert-success d-flex align-items-center rounded-5" role="alert" data-auto-dismiss>
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= session()->getFlashdata('pesan'); ?>
    </div>
<?php endif; ?>

<!-- Tabel produk -->
<div class="card rounded-5 shadow border-0 ">
    <div class="table-responsive rounded-5">
        <table class="table table-hover border-2 align-middle mb-0">
            <thead class="table table-danger">
                <tr>
                    <th class="text-center ps-3">No</th>
                    <th>Kode</th>
                    <th>Nama Produk</th>
                    <th class="text-start">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody class="table-white">
                <?php $i = 1; ?>

                <?php foreach ($produk as $p) : ?>
                    <tr>
                        <td class="ps-3 text-center"><?= $i++; ?></td>
                        <td><span class="badge text-bg-light border"><?= esc($p['kode_produk']); ?></span></td>
                        <td class="fw-semibold"><?= esc($p['nama_produk']); ?></td>
                        <td class="text-start">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <!-- stok 5 ke bawah ditandai merah -->
                            <span class="badge text-bg-<?= $p['stok'] > 5 ? 'success' : 'danger' ?>">
                                <?= $p['stok']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="/produk/edit/<?= $p['id_produk']; ?>" class="btn btn-warning border-0 fw-medium shadow-sm btn-sm rounded-4 p-2">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <!-- Form hapus --> 
                            <form
                                action="/produk/<?= $p['id_produk']; ?>"
                                method="post"
                                class="d-inline form-hapus"
                            >
                                <?= csrf_field(); ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger border-0 fw-medium shadow-sm rounded-4 btn-sm p-2">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($produk)) : ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('.produk-header').css({ opacity: 0, marginTop: '12px' }).animate({
            opacity: 1,
            marginTop: 0
        }, 400);

        $('.produk-card').css({ opacity: 0, marginTop: '16px' }).delay(150).animate({
            opacity: 1,
            marginTop: 0
        }, 500);

        $('.produk-card tbody tr').each(function(index) {
            $(this)
                .css({ opacity: 0, position: 'relative', top: '10px' })
                .delay(650 + index * 75)
                .animate({ opacity: 1, top: 0 }, 350);
        });

        $('.produk-card .btn').on('mouseenter', function() {
            $(this).stop(true).animate({ opacity: 0.75 }, 120);
        }).on('mouseleave', function() {
            $(this).stop(true).animate({ opacity: 1 }, 120);
        });

        $('.form-hapus').on('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
                return;
            }

            $(this).find('button[type="submit"]')
                .prop('disabled', true)
                .html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menghapus...');
        });
    });
</script>
<?= $this->endSection() ?>