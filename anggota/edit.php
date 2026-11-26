
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Edit Anggota';

// Mengambil ID anggota dari URL
$id_anggota = $_GET['id_anggota'] ?? '';

// Memeriksa apakah ID anggota tersedia
if ($id_anggota === '') {
    set_flash('danger', 'ID anggota tidak ditemukan.');
    redirect(BASE_URL . '/anggota/index.php');
}

// Mengambil data anggota berdasarkan ID
$stmt = $pdo->prepare(
    "SELECT * FROM anggota WHERE id_anggota = :id_anggota"
);
$stmt->execute([':id_anggota' => $id_anggota]);
$anggota = $stmt->fetch();

// Jika anggota tidak ditemukan
if (!$anggota) {
    set_flash('danger', 'Data anggota tidak ditemukan.');
    redirect(BASE_URL . '/anggota/index.php');
}

$error = '';

// Memproses perubahan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $kota = trim($_POST['kota'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if ($nama === '') {
        $error = 'Nama anggota wajib diisi.';

    } elseif (
        $jenis_kelamin !== '' &&
        !in_array($jenis_kelamin, ['L', 'P'], true)
    ) {
        $error = 'Jenis kelamin tidak valid.';

    } else {
        try {
            $sql = "UPDATE anggota SET
                    nama = :nama,
                    jenis_kelamin = :jenis_kelamin,
                    kota = :kota,
                    no_hp = :no_hp
                    WHERE id_anggota = :id_anggota";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':nama' => $nama,
                ':jenis_kelamin' => $jenis_kelamin !== ''
                    ? $jenis_kelamin : null,
                ':kota' => $kota !== '' ? $kota : null,
                ':no_hp' => $no_hp !== '' ? $no_hp : null,
                ':id_anggota' => $id_anggota
            ]);

            set_flash('success', 'Data anggota berhasil diperbarui.');
            redirect(BASE_URL . '/anggota/index.php');

        } catch (PDOException $e) {
            $error = 'Gagal memperbarui data anggota. Periksa kembali data yang dimasukkan.';
        }
    }

    // Mempertahankan data formulir jika terjadi kesalahan
    $anggota['nama'] = $nama;
    $anggota['jenis_kelamin'] = $jenis_kelamin;
    $anggota['kota'] = $kota;
    $anggota['no_hp'] = $no_hp;
}

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Edit Anggota</h2>
<p class="text-muted">Ubah informasi anggota perpustakaan.</p>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">ID Anggota</label>
            <input type="text"
                   class="form-control"
                   value="<?= e($id_anggota) ?>"
                   readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Anggota *</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?= e($anggota['nama']) ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select">
                <option value="">-- Pilih Jenis Kelamin --</option>

                <option value="L"
                    <?= $anggota['jenis_kelamin'] === 'L'
                        ? 'selected' : '' ?>>
                    Laki-laki
                </option>

                <option value="P"
                    <?= $anggota['jenis_kelamin'] === 'P'
                        ? 'selected' : '' ?>>
                    Perempuan
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Kota</label>
            <input type="text"
                   name="kota"
                   class="form-control"
                   value="<?= e($anggota['kota']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text"
                   name="no_hp"
                   class="form-control"
                   value="<?= e($anggota['no_hp']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Daftar</label>
            <input type="text"
                   class="form-control"
                   value="<?= e($anggota['tgl_daftar']) ?>"
                   readonly>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="<?= BASE_URL ?>/anggota/index.php"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
