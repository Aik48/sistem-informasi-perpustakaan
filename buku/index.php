
<?php
// Menghubungkan ke database
require_once __DIR__ . '/../config/config.php';

// Memanggil fungsi pendukung
require_once __DIR__ . '/../includes/functions.php';

// Judul halaman
$page_title = 'Data Buku';

// Mengambil kata kunci pencarian
$q = trim($_GET['q'] ?? '');

// Mengambil data buku
if ($q !== '') {
    $sql = "SELECT * FROM buku
            WHERE judul LIKE :q1
               OR penulis LIKE :q2
            ORDER BY kode_buku ASC";

    $stmt = $pdo->prepare($sql);
    $keyword = '%' . $q . '%';
    $stmt->execute([
        'q1' => $keyword,
        'q2' => $keyword
    ]);
} else {
    $stmt = $pdo->query(
        "SELECT * FROM buku ORDER BY kode_buku ASC"
    );
}

$buku = $stmt->fetchAll();

// Memanggil header
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Data Buku</h2>
        <p class="text-muted">Daftar buku perpustakaan</p>
    </div>

    <a href="<?= BASE_URL ?>/buku/tambah.php"
       class="btn btn-primary">
        + Tambah Buku
    </a>
</div>

<!-- Form Pencarian -->
<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text"
               name="q"
               class="form-control"
               placeholder="Cari judul buku atau penulis..."
               value="<?= e($q) ?>">

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="<?= BASE_URL ?>/buku/index.php"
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
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>ID Kategori</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($buku) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($buku as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row['kode_buku']) ?></td>
                            <td><?= e($row['judul']) ?></td>
                            <td><?= e($row['penulis']) ?></td>
                            <td><?= e($row['penerbit']) ?></td>
                            <td><?= e($row['tahun_terbit']) ?></td>
                            <td><?= e($row['id_kategori']) ?></td>
                            <td><?= e($row['stok']) ?></td>

                            <td>
                                <a href="<?= BASE_URL ?>/buku/edit.php?kode_buku=<?= urlencode($row['kode_buku']) ?>"
                                   class="btn btn-warning btn-sm mb-1">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="<?= BASE_URL ?>/buku/hapus.php"
                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?');"
                                      class="d-inline">

                                    <input type="hidden"
                                           name="kode_buku"
                                           value="<?= e($row['kode_buku']) ?>">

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
                        <td colspan="9" class="text-center">
                            Tidak ada buku yang cocok dengan pencarian.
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
