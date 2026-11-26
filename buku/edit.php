
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Edit Buku';

// Mengambil kode buku dari URL
$kode_buku = $_GET['kode_buku'] ?? '';

// Memeriksa apakah kode buku tersedia
if ($kode_buku === '') {
    set_flash('danger', 'Kode buku tidak ditemukan.');
    redirect(BASE_URL . '/buku/index.php');
}

// Mengambil data buku berdasarkan kode
$stmt = $pdo->prepare(
    "SELECT * FROM buku WHERE kode_buku = :kode_buku"
);
$stmt->execute([':kode_buku' => $kode_buku]);
$buku = $stmt->fetch();

// Jika buku tidak ditemukan
if (!$buku) {
    set_flash('danger', 'Data buku tidak ditemukan.');
    redirect(BASE_URL . '/buku/index.php');
}

// Mengambil daftar kategori
$stmt_kategori = $pdo->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
$kategori = $stmt_kategori->fetchAll();

$error = '';

// Memproses perubahan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul = trim($_POST['judul'] ?? '');
    $penulis = trim($_POST['penulis'] ?? '');
    $penerbit = trim($_POST['penerbit'] ?? '');
    $tahun_terbit = trim($_POST['tahun_terbit'] ?? '');
    $id_kategori = trim($_POST['id_kategori'] ?? '');
    $stok = trim($_POST['stok'] ?? '');

    if (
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
            $sql = "UPDATE buku SET
                    judul = :judul,
                    penulis = :penulis,
                    penerbit = :penerbit,
                    tahun_terbit = :tahun_terbit,
                    id_kategori = :id_kategori,
                    stok = :stok
                    WHERE kode_buku = :kode_buku";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':judul' => $judul,
                ':penulis' => $penulis,
                ':penerbit' => $penerbit ?: null,
                ':tahun_terbit' => $tahun_terbit !== ''
                    ? $tahun_terbit : null,
                ':id_kategori' => $id_kategori,
                ':stok' => $stok,
                ':kode_buku' => $kode_buku
            ]);

            set_flash('success', 'Data buku berhasil diperbarui.');
            redirect(BASE_URL . '/buku/index.php');

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui buku. Periksa kembali data yang dimasukkan.';
        }
    }

    // Mempertahankan data formulir jika terjadi kesalahan
    $buku['judul'] = $judul;
    $buku['penulis'] = $penulis;
    $buku['penerbit'] = $penerbit;
    $buku['tahun_terbit'] = $tahun_terbit;
    $buku['id_kategori'] = $id_kategori;
    $buku['stok'] = $stok;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Edit Buku</h2>
<p class="text-muted">Ubah informasi buku perpustakaan.</p>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Kode Buku</label>
            <input type="text" class="form-control"
                   value="<?= e($kode_buku) ?>" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Judul Buku *</label>
            <input type="text" name="judul"
                   class="form-control" maxlength="100"
                   value="<?= e($buku['judul']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penulis *</label>
            <input type="text" name="penulis"
                   class="form-control" maxlength="50"
                   value="<?= e($buku['penulis']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Penerbit</label>
            <input type="text" name="penerbit"
                   class="form-control" maxlength="50"
                   value="<?= e($buku['penerbit']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit"
                   class="form-control"
                   value="<?= e($buku['tahun_terbit']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori *</label>
            <select name="id_kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>

                <?php foreach ($kategori as $kat): ?>
                    <option value="<?= e($kat['id_kategori']) ?>"
                        <?= $buku['id_kategori'] === $kat['id_kategori']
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
                   value="<?= e($buku['stok']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="<?= BASE_URL ?>/buku/index.php"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
