
<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Tambah Peminjaman';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota = $_POST['id_anggota'] ?? '';
    $kode_buku = $_POST['kode_buku'] ?? '';
    $id_petugas = $_POST['id_petugas'] ?? '';
    $tgl_pinjam = date('Y-m-d');

    try {
        if ($id_anggota === '' || $kode_buku === '') {
            throw new Exception('Anggota dan buku wajib dipilih.');
        }

        $pdo->beginTransaction();

        // Mengunci data buku dan memeriksa stok
        $stmt = $pdo->prepare(
            "SELECT stok FROM buku WHERE kode_buku = ? FOR UPDATE"
        );
        $stmt->execute([$kode_buku]);
        $buku = $stmt->fetch();

        if (!$buku) {
            throw new Exception('Data buku tidak ditemukan.');
        }

        if ($buku['stok'] <= 0) {
            throw new Exception('Stok buku habis, tidak dapat dipinjam.');
        }

        // Menyimpan transaksi peminjaman
        $stmt = $pdo->prepare(
            "INSERT INTO peminjaman
            (id_anggota, kode_buku, tgl_pinjam, tgl_kembali, denda, id_petugas)
            VALUES (?, ?, ?, NULL, 0, ?)"
        );

        $stmt->execute([
            $id_anggota,
            $kode_buku,
            $tgl_pinjam,
            $id_petugas !== '' ? $id_petugas : null
        ]);

        // Mengurangi stok buku
        $stmt = $pdo->prepare(
            "UPDATE buku SET stok = stok - 1 WHERE kode_buku = ?"
        );
        $stmt->execute([$kode_buku]);

        $pdo->commit();

        header('Location: ' . BASE_URL . '/peminjaman/index.php');
        exit;

    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = $e->getMessage();
    }
}

// Mengambil daftar anggota
$anggota = $pdo->query(
    "SELECT id_anggota, nama FROM anggota ORDER BY nama"
)->fetchAll();

// Mengambil daftar buku yang stoknya tersedia
$buku = $pdo->query(
    "SELECT kode_buku, judul, stok
     FROM buku
     WHERE stok > 0
     ORDER BY judul"
)->fetchAll();

// Mengambil daftar petugas
$petugas = $pdo->query(
    "SELECT id_petugas, nama_petugas FROM petugas ORDER BY nama_petugas"
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Tambah Peminjaman</h2>
<p class="text-muted">Form pencatatan peminjaman buku</p>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Anggota</label>
            <select name="id_anggota" class="form-select" required>
                <option value="">-- Pilih Anggota --</option>
                <?php foreach ($anggota as $a): ?>
                    <option value="<?= e($a['id_anggota']) ?>">
                        <?= e($a['id_anggota']) ?> -
                        <?= e($a['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Buku</label>
            <select name="kode_buku" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                <?php foreach ($buku as $b): ?>
                    <option value="<?= e($b['kode_buku']) ?>">
                        <?= e($b['kode_buku']) ?> -
                        <?= e($b['judul']) ?>
                        (Stok: <?= e($b['stok']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Petugas</label>
            <select name="id_petugas" class="form-select">
                <option value="">-- Pilih Petugas --</option>
                <?php foreach ($petugas as $p): ?>
                    <option value="<?= e($p['id_petugas']) ?>">
                        <?= e($p['nama_petugas']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Pinjam</label>
            <input type="text" class="form-control"
                   value="<?= date('d-m-Y') ?>" readonly>
        </div>

        <div class="alert alert-info">
            Lama peminjaman maksimal 7 hari.
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Peminjaman
        </button>

        <a href="<?= BASE_URL ?>/peminjaman/index.php"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
