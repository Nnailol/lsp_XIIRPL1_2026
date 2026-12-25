<?php
$uri = service('request')->getUri();
$seg = $uri->getSegment(1); // menu yang sedang aktif
$isTransaksiCreate = $seg === 'transaksi' && $uri->getSegment(2) === 'create';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Sistem Informasi Toko' ?></title>

    <!-- Bootstrap CSS dan Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        .bg-pink {
            background-color: #f6c7b5;
        }

        .bg-maroon {
            background-color: #5a4741;
        }

        .btn-pink {
            background-color: #f6c7b5;
            color: #5a4741;
        }

        .btn-maroon {
            color: #f6c7b5;
            background-color: #5a4741;
        }

        .text-maroon {
            color: #5a4741;
        }

        .text-pink {
            color: #f6c7b5;
        }

        .bg-body {
            background-color: #fff1ea;
        }
    </style>
</head>
<body class="bg-body">

    <div class="row g-0 min-vh-100">

        <!-- Sidebar -->
        <aside class="col-md-3 col-lg-2 bg-maroon border-end p-3">
            <a href="/" class="d-flex align-items-center text-decoration-none text-light fw-bolder fs-5 mt-1 font-monospace mb-3">
                <i class="bi bi-handbag-fill fs-3 text-white mb-1 me-2"></i>
                <span class="text-pink">Hunbag.</span>
            </a>

            <ul class="nav nav flex-column gap-2">
                <li class="nav-item">
                    <a class="nav-link rounded-4 <?= $seg == '' ? 'active bg-pink text-danger-emphasis fw-medium' : 'text-white border' ?>" href="/">
                        <i class="bi bi-house-exclamation me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-4 <?= $seg == 'produk' ? 'active bg-pink text-danger-emphasis fw-medium' : 'text-white border' ?>" href="/produk">
                        <i class="bi bi-handbag me-2 "></i>Kelola Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-4 <?= $seg == 'transaksi' ? 'active bg-pink text-danger-emphasis fw-medium' : 'text-white border' ?>" href="/transaksi">
                        <i class="bi bi-cart3 me-2"></i>Kasir / Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-4 <?= $seg == 'laporan' ? 'active bg-pink text-danger-emphasis fw-medium' : 'text-white border' ?>" href="/laporan">
                        <i class="bi bi-clipboard2-check me-2"></i>Laporan
                    </a>
                </li>
            </ul>
        </aside>

        <!-- Area kanan -->
        <main class="col-md-9 col-lg-10">

            <!-- Bar atas -->
            <div class=" border-bottom shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold text-maroon"><?= $title ?? 'Sistem Informasi Toko' ?></span>
                <small class="text-muted"><?= date('d M Y') ?></small>
            </div>

            <!-- Konten utama -->
            <div class="p-4 page-content">
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <!-- jQuery CDN & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Global jQuery -->
    <script>
        $(document).ready(function() {
            <?php if (! $isTransaksiCreate) : ?>
            $('.page-content').hide().fadeIn(500);
            <?php endif; ?>

            $('.alert[data-auto-dismiss]').each(function() {
                var alert = $(this);

                setTimeout(function() {
                    alert.stop(true, true).fadeTo(500, 0).slideUp(300, function() {
                        alert.remove();
                    });
                }, 3000);
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>