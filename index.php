<?php
include 'config/koneksi.php';

// Fitur pencarian sederhana
$keyword = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
if ($keyword != '') {
    $query_umkm = mysqli_query($conn, "SELECT * FROM umkm WHERE nama_produk LIKE '%$keyword%' OR nama_usaha LIKE '%$keyword%' ORDER BY id DESC");
} else {
    $query_umkm = mysqli_query($conn, "SELECT * FROM umkm ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog UMKM - Desa Kertamanah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --tosca-muda: #48A899;
            --tosca-gelap: #358578;
            --baby-pink: #F2D7EE;
            --cream-coksu: #F7F1E3;
            --teks-gelap: #2C3E50;
        }
        body {
            color: var(--teks-gelap);
        }
        .navbar-custom {
            background-color: var(--baby-pink) !important;
        }
        .bg-cream {
            background-color: var(--cream-coksu) !important;
        }
        .text-tosca {
            color: var(--tosca-muda) !important;
        }
        .btn-tosca {
            background-color: var(--tosca-muda);
            color: white;
            border: none;
        }
        .btn-tosca:hover {
            background-color: var(--tosca-gelap);
            color: white;
        }
        .btn-outline-tosca {
            border: 1px solid var(--tosca-muda);
            color: var(--tosca-muda);
            background-color: transparent;
        }
        .btn-outline-tosca:hover {
            background-color: var(--tosca-muda);
            color: white;
        }
        .card-img-top {
            height: 220px;
            object-fit: cover;
        }
        .card-umkm {
            transition: transform 0.2s;
        }
        .card-umkm:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">UMKM Kertamanah</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link active fw-bold" href="index.php">Katalog Produk</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-tosca fw-semibold px-3" href="http://localhost/desa-kertamanah/">← Kembali ke Web Desa</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header & Pencarian -->
    <header class="py-5 bg-cream text-center">
        <div class="container">
            <h1 class="fw-bold text-tosca mb-2">Katalog UMKM Desa Kertamanah</h1>
            <p class="text-muted mb-4">Dukung produk lokal karya masyarakat Desa Kertamanah.</p>
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <form method="GET" action="index.php" class="d-flex gap-2">
                        <input type="text" name="cari" class="form-control" placeholder="Cari produk atau nama usaha..." value="<?= htmlspecialchars($keyword); ?>">
                        <button type="submit" class="btn btn-tosca fw-semibold px-4">Cari</button>
                        <?php if ($keyword != ''): ?>
                            <a href="index.php" class="btn btn-outline-tosca">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Daftar Produk UMKM -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <?php if ($query_umkm && mysqli_num_rows($query_umkm) > 0): ?>
                    <?php while ($u = mysqli_fetch_assoc($query_umkm)): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100 shadow-sm border-0 card-umkm">
                                <img src="assets/img/<?= htmlspecialchars($u['foto'] ?: 'default.jpg'); ?>" class="card-img-top" alt="<?= htmlspecialchars($u['nama_produk']); ?>">
                                <div class="card-body d-flex flex-column">
                                    <small class="text-muted mb-1"><?= htmlspecialchars($u['nama_usaha'] ?? 'UMKM Desa'); ?></small>
                                    <h5 class="card-title fw-bold text-tosca mb-1"><?= htmlspecialchars($u['nama_produk']); ?></h5>
                                    <p class="fw-bold mb-2">Rp <?= number_format($u['harga'], 0, ',', '.'); ?></p>
                                    <p class="card-text text-muted small flex-grow-1"><?= nl2br(htmlspecialchars($u['deskripsi'] ?? '')); ?></p>
                                    <?php if (!empty($u['no_wa'])): ?>
                                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $u['no_wa']); ?>?text=Halo,%20saya%20tertarik%20dengan%20produk%20<?= urlencode($u['nama_produk']); ?>" target="_blank" class="btn btn-tosca btn-sm w-100 mt-2 fw-semibold">Pesan via WhatsApp</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="alert alert-secondary text-center">
                            <?= $keyword != '' ? 'Produk tidak ditemukan untuk pencarian "' . htmlspecialchars($keyword) . '".' : 'Data produk UMKM belum ditambahkan.'; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white text-center py-4 mt-4">
        <div class="container">
            <p class="mb-1 fw-bold">Katalog UMKM Desa Kertamanah</p>
            <p class="small text-secondary mb-0">&copy; 2026 - 2027 KKN Desa Kertamanah. Semua hak dilindungi.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>