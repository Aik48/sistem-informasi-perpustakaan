
<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Tambah Buku';

// Mengambil daftar kategori
$stmt_kategori = $pdo->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
$kategori = $stmt_kategori->fetchAll();

$error = '';

// Memproses formulir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode_buku = trim($_POST['kode_buku'] ?? '');
    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $tahun_terbit = trim($_POST['tahun_terbit'] ?? '');
    $id_kategori = trim($_POST['id_kategori'] ?? '');
    $stok = trim($_POST['stok'] ?? '');

    if (
        $kode_buku === '' ||
        $judul === '' ||
        $penulis === '' ||
        $id_kategori === '' ||
        $stok === ''
    ) {
        $error = 'Kolom wajib harus diisi.';
    } elseif (!ctype_digit($stok)) {
        $error = 'Stok harus berupa angka nol atau lebih.';
    } else {
        try {
            $sql = "INSERT INTO buku
                    (kode_buku, judul, penulis, penerbit,
                     tahun_terbit, id_kategori, stok)
                    VALUES
                    (:kode_buku, :judul, :penulis, :penerbit,
                     :tahun_terbit, :id_kategori, :stok)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':kode_buku' => $kode_buku,
                ':judul' => $judul,
                ':penulis' => $penulis,
                ':penerbit' => $penerbit ?: null,
                ':tahun_terbit' => $tahun_terbit !== ''
                    ? $tahun_terbit : null,
                ':id_kategori' => $id_kategori,
                ':stok' => $stok
            ]);

            set_flash('success', 'Buku berhasil ditambahkan.');
            redirect(BASE_URL . '/buku/index.php');

        } catch (PDOException $e) {
            $error = 'Gagal menambahkan buku. Pastikan kode buku belum digunakan.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Tambah Buku</h2>
<p class="text-muted">Masukkan informasi buku baru.</p>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Kode Buku *</label>
            <input type="text" name="kode_buku"
                   class="form-control" maxlength="4"
                   value="<?= e($_POST['kode_buku'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku *</label>
            <input type="text" name="judul"
                   class="form-control" maxlength="100"
                   value="<?= e($_POST['judul'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis *</label>
            <input type="text" name="penulis"
                   class="form-control" maxlength="50"
                   value="<?= e($_POST['penulis'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit"
                   class="form-control" maxlength="50"
                   value="<?= e($_POST['penerbit'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   class="form-control"
                   value="<?= e($_POST['tahun_terbit'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori *</label>
            <select name="id_kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($kategori as $kat): ?>
                    <option value="<?= e($kat['id_kategori']) ?>"
                        <?= (($_POST['id_kategori'] ?? '') === $kat['id_kategori'])
                            ? 'selected' : '' ?>>
                        <?= e($kat['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok *</label>
            <input type="number" name="stok"
                   class="form-control" min="0"
                   value="<?= e($_POST['stok'] ?? '0') ?>"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Buku
        </button>

        <a href="<?= BASE_URL ?>/buku/index.php"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
