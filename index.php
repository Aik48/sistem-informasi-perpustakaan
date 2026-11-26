
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

// Judul halaman
$page_title = 'Beranda';

// Menghitung jumlah buku
$stmt = $pdo->query("SELECT COUNT(*) FROM buku");
$total_buku = $stmt->fetchColumn();

// Menghitung jumlah anggota
$stmt = $pdo->query("SELECT COUNT(*) FROM anggota");
$total_anggota = $stmt->fetchColumn();

// Menghitung seluruh transaksi peminjaman
$stmt = $pdo->query("SELECT COUNT(*) FROM peminjaman");
$total_peminjaman = $stmt->fetchColumn();

// Menghitung buku yang belum dikembalikan
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM peminjaman
     WHERE tgl_kembali IS NULL"
);
$belum_kembali = $stmt->fetchColumn();

// Memanggil header
require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
    <h2>Dashboard Perpustakaan</h2>
    <p class="text-muted">
        Selamat datang di Sistem Informasi Perpustakaan.
        Kelola data buku, anggota, dan peminjaman melalui halaman ini.
    </p>
</div>

<!-- Ringkasan Data -->
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="card border-primary h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Buku</h6>
                <h2 class="text-primary">
                    <?= e($total_buku) ?>
                </h2>
                <a href="<?= BASE_URL ?>/buku/index.php"
                   class="btn btn-outline-primary btn-sm">
                    Lihat Buku
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-success h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Anggota</h6>
                <h2 class="text-success">
                    <?= e($total_anggota) ?>
                </h2>
                <a href="<?= BASE_URL ?>/anggota/index.php"
                   class="btn btn-outline-success btn-sm">
                    Lihat Anggota
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-info h-100">
            <div class="card-body">
                <h6 class="text-muted">Total Peminjaman</h6>
                <h2 class="text-info">
                    <?= e($total_peminjaman) ?>
                </h2>
                <a href="<?= BASE_URL ?>/peminjaman/index.php"
                   class="btn btn-outline-info btn-sm">
                    Lihat Peminjaman
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-warning h-100">
            <div class="card-body">
                <h6 class="text-muted">Belum Dikembalikan</h6>
                <h2 class="text-warning">
                    <?= e($belum_kembali) ?>
                </h2>
                <a href="<?= BASE_URL ?>/peminjaman/index.php?status=belum"
                   class="btn btn-outline-warning btn-sm">
                    Lihat Transaksi
                </a>
            </div>
        </div>
    </div>

</div>

<!-- Menu Utama -->
<div class="card p-4">
    <h4 class="mb-3">Menu Utama</h4>

    <div class="row g-3">

        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/buku/index.php"
               class="btn btn-primary w-100 py-3">
                Data Buku
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/anggota/index.php"
               class="btn btn-success w-100 py-3">
                Data Anggota
            </a>
        </div>

        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/peminjaman/index.php"
               class="btn btn-info w-100 py-3">
                Data Peminjaman
            </a>
        </div>

    </div>
</div>

<?php
// Memanggil footer
require_once __DIR__ . '/includes/footer.php';
?>
