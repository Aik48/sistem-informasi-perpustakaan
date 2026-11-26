
<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

$page_title = 'Tambah Anggota';

$error = '';

// Memproses formulir
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_anggota = strtoupper(trim($_POST['id_anggota'] ?? ''));
    $nama = trim($_POST['nama'] ?? '');
    $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
    $kota = trim($_POST['kota'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    // Validasi data
    if (
        $id_anggota === '' ||
        $nama === ''
    ) {
        $error = 'ID Anggota dan Nama wajib diisi.';

    } elseif (!preg_match('/^A[0-9]{3}$/', $id_anggota)) {
        $error = 'Format ID Anggota harus A diikuti 3 angka, contoh A001.';

    } elseif (
        $jenis_kelamin !== '' &&
        !in_array($jenis_kelamin, ['L', 'P'], true)
    ) {
        $error = 'Jenis kelamin tidak valid.';

    } else {
        try {
            $sql = "INSERT INTO anggota
                    (id_anggota, nama, jenis_kelamin, kota, no_hp, tgl_daftar)
                    VALUES
                    (:id_anggota, :nama, :jenis_kelamin, :kota, :no_hp, CURDATE())";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':id_anggota' => $id_anggota,
                ':nama' => $nama,
                ':jenis_kelamin' => $jenis_kelamin !== ''
                    ? $jenis_kelamin : null,
                ':kota' => $kota !== '' ? $kota : null,
                ':no_hp' => $no_hp !== '' ? $no_hp : null
            ]);

            set_flash('success', 'Anggota berhasil ditambahkan.');
            redirect(BASE_URL . '/anggota/index.php');

        } catch (PDOException $e) {
            $error = 'Gagal menambahkan anggota. Pastikan ID Anggota belum digunakan.';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h2>Tambah Anggota</h2>
<p class="text-muted">Masukkan informasi anggota perpustakaan baru.</p>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="card p-4">
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">ID Anggota *</label>
            <input type="text"
                   name="id_anggota"
                   class="form-control"
                   maxlength="4"
                   placeholder="Contoh: A001"
                   value="<?= e($_POST['id_anggota'] ?? '') ?>"
                   required>
            <small class="text-muted">
                Format ID harus menggunakan huruf A dan 3 angka.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Anggota *</label>
            <input type="text"
                   name="nama"
                   class="form-control"
                   value="<?= e($_POST['nama'] ?? '') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-select">
                <option value="">-- Pilih Jenis Kelamin --</option>

                <option value="L"
                    <?= (($_POST['jenis_kelamin'] ?? '') === 'L')
                        ? 'selected' : '' ?>>
                    Laki-laki
                </option>

                <option value="P"
                    <?= (($_POST['jenis_kelamin'] ?? '') === 'P')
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
                   value="<?= e($_POST['kota'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor HP</label>
            <input type="text"
                   name="no_hp"
                   class="form-control"
                   value="<?= e($_POST['no_hp'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Daftar</label>
            <input type="text"
                   class="form-control"
                   value="<?= date('d-m-Y') ?>"
                   readonly>
            <small class="text-muted">
                Tanggal daftar akan disimpan otomatis saat anggota ditambahkan.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Anggota
        </button>

        <a href="<?= BASE_URL ?>/anggota/index.php"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
