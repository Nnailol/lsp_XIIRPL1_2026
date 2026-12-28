<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<!-- Pesan error dari server (misalnya stok kurang / uang kurang) -->
<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger d-flex align-items-center rounded-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= session()->getFlashdata('error'); ?>
    </div>
<?php endif; ?>

<form id="form-transaksi" action="/transaksi/save" method="post">
    <?= csrf_field(); ?>
    <input type="hidden" name="metode_pembayaran" id="metode_pembayaran_input" value="tunai">

    <!-- Tempat hidden input id_produk[] dan jumlah[] untuk setiap item keranjang -->
    <div id="keranjang_hidden_inputs"></div>

    <div class="row g-3">
        <div class="col-lg-7">

            <!-- Pilih produk -->
            <div class="card shadow-sm border mb-3">
                <div class="card-header bg-pink text-maroon fw-medium">
                    <i class="bi bi-handbag me-2"></i>Pilih Produk
                </div>

                <div class="card-body text-maroon fw-medium">
                    <div class="mb-3">
                        <label for="id_produk_pilih" class="form-label">Produk</label>

                        <select class="form-select text-muted" id="id_produk_pilih">
                            <option value="" data-harga="0" data-stok="0" data-nama="">-- Pilih Produk --</option>

                            <?php foreach ($produk as $p) : ?>
                                <option
                                    value="<?= $p['id_produk']; ?>"
                                    data-harga="<?= $p['harga']; ?>"
                                    data-stok="<?= $p['stok']; ?>"
                                    data-nama="<?= esc($p['nama_produk']); ?>"
                                >
                                    <?= esc($p['nama_produk']); ?>
                                    (Stok: <?= $p['stok']; ?> | Harga: Rp <?= number_format($p['harga'], 0, ',', '.'); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 align-items-end">
                        <div class="col-6">
                            <label for="jumlah_pilih" class="form-label">Jumlah</label>
                            <input type="number" class="form-control text-muted" id="jumlah_pilih" min="1" value="1">
                        </div>
                        <div class="col-6">
                            <button type="button" id="btn_tambah_keranjang" class="btn btn-maroon w-100 rounded-4 border-0 fw-medium shadow-sm">
                                <i class="bi bi-plus-circle me-1"></i>Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                    <div id="peringatan_pilih" class="text-danger small mt-2 d-none"></div>
                </div>
            </div>

            <!-- Keranjang belanja -->
            <div class="card shadow-sm border">
                <div class="card-header bg-pink text-maroon fw-medium">
                    <i class="bi bi-cart3 me-2"></i>Keranjang Belanja
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="keranjang_body">
                            <tr id="keranjang_kosong">
                                <td colspan="4" class="text-center text-muted py-3">Keranjang masih kosong.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">

            <!-- Ringkasan & pembayaran -->
            <div class="card shadow-sm border">
                <div class="card-header bg-pink text-maroon fw-medium">
                    <i class="bi bi-wallet2 me-2"></i>Pembayaran
                </div>

                <div class="card-body text-maroon fw-medium">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>Total Belanja</span>
                        <strong id="tampil_total" class="fs-5">Rp 0</strong>
                    </div>

                    <!-- Metode pembayaran -->
                    <label class="form-label d-block">Metode Pembayaran</label>
                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="metode_pilih" id="metode_tunai" value="tunai" checked>
                        <label class="btn btn-outline-secondary rounded-start-4" for="metode_tunai">
                            <i class="bi bi-cash-coin me-1"></i>Tunai
                        </label>

                        <input type="radio" class="btn-check" name="metode_pilih" id="metode_qris" value="qris">
                        <label class="btn btn-outline-secondary rounded-end-4" for="metode_qris">
                            <i class="bi bi-qr-code me-1"></i>QRIS
                        </label>
                    </div>

                    <!-- Form tunai -->
                    <div id="blok_tunai">
                        <div class="mb-3">
                            <label for="uang_bayar" class="form-label">Uang Diterima dari Customer</label>
                            <div class="input-group">
                                <span class="input-group-text text-maroon bg-pink">Rp</span>
                                <input type="number" class="form-control text-muted" id="uang_bayar" name="uang_bayar" min="0" value="0">
                            </div>
                        </div>

                        <div id="info_kembalian" class="alert py-2 mb-0 d-flex justify-content-between align-items-center rounded-4">
                            <span id="info_kembalian_label">Kembalian:</span>
                            <strong id="tampil_kembalian">Rp 0</strong>
                        </div>
                    </div>

                    <!-- Info QRIS -->
                    <div id="blok_qris" class="d-none">
                        <div class="alert alert-info py-2 mb-0 rounded-4 d-flex align-items-center">
                            <i class="bi bi-qr-code-scan fs-4 me-2"></i>
                            <span>Customer membayar tepat sesuai total melalui QRIS. Tidak ada kembalian.</span>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white text-end">
                    <a href="/transaksi" class="btn btn-maroon rounded-4 border-0 fw-medium shadow-sm">Kembali</a>
                    <button type="submit" id="btn_proses" class="btn btn-pink border-0 fw-medium shadow-sm rounded-4" disabled>
                        <i class="bi bi-check-circle me-1"></i>Proses Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // keranjang[id_produk] = { nama, harga, stok, jumlah }
        let keranjang = {};

        function formatRupiah(angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        }

        function hitungTotal() {
            let total = 0;
            $.each(keranjang, function(id, item) {
                total += item.harga * item.jumlah;
            });
            return total;
        }

        function renderKeranjang() {
            let $body = $('#keranjang_body');
            let $hidden = $('#keranjang_hidden_inputs');

            $body.empty();
            $hidden.empty();

            let isiAda = false;

            $.each(keranjang, function(id, item) {
                isiAda = true;
                let subtotal = item.harga * item.jumlah;

                $body.append(`
                    <tr>
                        <td>${item.nama}<br><small class="text-muted">@ ${formatRupiah(item.harga)}</small></td>
                        <td class="text-center">${item.jumlah}</td>
                        <td class="text-end">${formatRupiah(subtotal)}</td>
                        <td class="text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-3 btn-hapus-item" data-id="${id}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);

                $hidden.append(`<input type="hidden" name="id_produk[]" value="${id}">`);
                $hidden.append(`<input type="hidden" name="jumlah[]" value="${item.jumlah}">`);
            });

            if (! isiAda) {
                $body.append('<tr id="keranjang_kosong"><td colspan="4" class="text-center text-muted py-3">Keranjang masih kosong.</td></tr>');
            }

            let total = hitungTotal();
            $('#tampil_total').text(formatRupiah(total));

            hitungPembayaran();
            cekTombolProses();
        }

        function hitungPembayaran() {
            let total = hitungTotal();
            let metode = $('input[name=metode_pilih]:checked').val();

            if (metode === 'qris') {
                $('#blok_tunai').addClass('d-none');
                $('#blok_qris').removeClass('d-none');
                return;
            }

            $('#blok_tunai').removeClass('d-none');
            $('#blok_qris').addClass('d-none');

            let uangBayar = parseInt($('#uang_bayar').val()) || 0;
            let kembalian = uangBayar - total;

            if (kembalian < 0) {
                $('#info_kembalian').removeClass('alert-success').addClass('alert-danger');
                $('#info_kembalian_label').text('Uang kurang:');
                $('#tampil_kembalian').text(formatRupiah(Math.abs(kembalian)));
            } else {
                $('#info_kembalian').removeClass('alert-danger').addClass('alert-success');
                $('#info_kembalian_label').text('Kembalian:');
                $('#tampil_kembalian').text(formatRupiah(kembalian));
            }
        }

        function cekTombolProses() {
            let total = hitungTotal();
            let metode = $('input[name=metode_pilih]:checked').val();
            let keranjangKosong = $.isEmptyObject(keranjang);

            if (keranjangKosong) {
                $('#btn_proses').prop('disabled', true);
                return;
            }

            if (metode === 'tunai') {
                let uangBayar = parseInt($('#uang_bayar').val()) || 0;
                $('#btn_proses').prop('disabled', uangBayar < total);
            } else {
                $('#btn_proses').prop('disabled', false);
            }
        }

        // Tambah produk ke keranjang
        $('#btn_tambah_keranjang').on('click', function() {
            let $opt = $('#id_produk_pilih option:selected');
            let id = $opt.val();
            let $peringatan = $('#peringatan_pilih').addClass('d-none').text('');

            if (! id) {
                $peringatan.removeClass('d-none').text('Pilih produk terlebih dahulu.');
                return;
            }

            let harga = parseInt($opt.data('harga')) || 0;
            let stok  = parseInt($opt.data('stok')) || 0;
            let nama  = $opt.data('nama');
            let jumlahTambah = parseInt($('#jumlah_pilih').val()) || 0;

            if (jumlahTambah < 1) {
                $peringatan.removeClass('d-none').text('Jumlah beli harus lebih dari 0.');
                return;
            }

            let jumlahSudahDiKeranjang = keranjang[id] ? keranjang[id].jumlah : 0;
            let totalJumlah = jumlahSudahDiKeranjang + jumlahTambah;

            if (totalJumlah > stok) {
                $peringatan.removeClass('d-none').text('Stok "' + nama + '" tidak mencukupi. Sisa stok: ' + stok + '.');
                return;
            }

            keranjang[id] = {
                nama: nama,
                harga: harga,
                stok: stok,
                jumlah: totalJumlah
            };

            $('#jumlah_pilih').val(1);
            $('#id_produk_pilih').val('');
            renderKeranjang();
        });

        // Hapus item dari keranjang
        $('#keranjang_body').on('click', '.btn-hapus-item', function() {
            let id = $(this).data('id');
            delete keranjang[id];
            renderKeranjang();
        });

        // Ganti metode pembayaran
        $('input[name=metode_pilih]').on('change', function() {
            $('#metode_pembayaran_input').val($(this).val());
            hitungPembayaran();
            cekTombolProses();
        });

        // Hitung ulang kembalian saat uang dibayar diubah
        $('#uang_bayar').on('keyup change', function() {
            hitungPembayaran();
            cekTombolProses();
        });

        // Penjagaan terakhir sebelum form benar-benar dikirim
        $('#form-transaksi').on('submit', function(e) {
            if ($.isEmptyObject(keranjang)) {
                e.preventDefault();
                alert('Keranjang masih kosong. Tambahkan produk terlebih dahulu.');
                return;
            }

            let metode = $('input[name=metode_pilih]:checked').val();

            if (metode === 'tunai') {
                let total = hitungTotal();
                let uangBayar = parseInt($('#uang_bayar').val()) || 0;

                if (uangBayar < total) {
                    e.preventDefault();
                    alert('Uang pembayaran kurang! Transaksi tidak bisa diproses.');
                }
            }
        });

        renderKeranjang();
    });
</script>
<?= $this->endSection() ?>
