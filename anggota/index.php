
<?php
// Menghubungkan ke database
require_once __DIR__ . '/../config/config.php';

// Memanggil fungsi pendukung
require_once __DIR__ . '/../includes/functions.php';

// Judul halaman
$page_title = 'Data Anggota';

// Mengambil kata kunci pencarian
$q = trim($_GET['q'] ?? '');

// Mengambil data anggota
if ($q !== '') {
    $sql = "SELECT * FROM anggota
            WHERE id_anggota LIKE :q1
               OR nama LIKE :q2
               OR kota LIKE :q3
            ORDER BY id_anggota ASC";

    $stmt = $pdo->prepare($sql);
    $keyword = '%' . $q . '%';

    $stmt->execute([
        'q1' => $keyword,
        'q2' => $keyword,
        'q3' => $keyword
    ]);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM anggota ORDER BY id_anggota ASC"
    );
}

$anggota = $stmt->fetchAll();

// Memanggil header
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Data Anggota</h2>
        <p class="text-muted">Daftar anggota perpustakaan</p>
    </div>

    <a href="<?= BASE_URL ?>/anggota/tambah.php"
       class="btn btn-primary">
        + Tambah Anggota
    </a>
</div>

<!-- Form Pencarian -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="q"
               class="form-control"
               placeholder="Cari ID anggota, nama, atau kota..."
               value="<?= e($q) ?>">

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="<?= BASE_URL ?>/anggota/index.php"
           class="btn btn-secondary">
            Reset
        </a>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>ID Anggota</th>
                    <th>Nama Anggota</th>
                    <th>Jenis Kelamin</th>
                    <th>Kota</th>
                    <th>No. HP</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($anggota) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($anggota as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row['id_anggota']) ?></td>
                            <td><?= e($row['nama']) ?></td>

                            <td>
                                <?php
                                if ($row['jenis_kelamin'] === 'L') {
                                    echo 'Laki-laki';
                                } elseif ($row['jenis_kelamin'] === 'P') {
                                    echo 'Perempuan';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>

                            <td><?= e($row['kota']) ?></td>
                            <td><?= e($row['no_hp']) ?></td>
                            <td><?= e($row['tgl_daftar']) ?></td>

                            <td>
                                <a href="<?= BASE_URL ?>/anggota/edit.php?id_anggota=<?= urlencode($row['id_anggota']) ?>"
                                   class="btn btn-warning btn-sm mb-1">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="<?= BASE_URL ?>/anggota/hapus.php"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus anggota ini?');"
                                      class="d-inline">

                                    <input type="hidden"
                                           name="id_anggota"
                                           value="<?= e($row['id_anggota']) ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm mb-1">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">
                            Tidak ada anggota yang cocok dengan pencarian.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<?php
// Memanggil footer
require_once __DIR__ . '/../includes/footer.php';
?>
