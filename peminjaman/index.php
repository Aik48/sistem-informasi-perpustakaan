
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Judul halaman
$page_title = 'Data Peminjaman';

// Mengambil filter status dari URL
$status = $_GET['status'] ?? 'semua';

// Memastikan nilai filter sesuai pilihan
if (!in_array($status, ['semua', 'belum', 'sudah'], true)) {
    $status = 'semua';
}

// Query dasar data peminjaman
$sql = "SELECT
            p.id_pinjam,
            p.id_anggota,
            a.nama AS nama_anggota,
            p.kode_buku,
            b.judul AS judul_buku,
            p.tgl_pinjam,
            p.tgl_kembali,
            p.denda,
            CASE
                WHEN p.tgl_kembali IS NULL THEN
                    GREATEST(DATEDIFF(CURDATE(), p.tgl_pinjam) - 7, 0)
                ELSE 0
            END AS hari_terlambat,
            p.id_petugas,
            pt.nama_petugas
        FROM peminjaman p
        INNER JOIN anggota a
            ON p.id_anggota = a.id_anggota
        INNER JOIN buku b
            ON p.kode_buku = b.kode_buku
        LEFT JOIN petugas pt
            ON p.id_petugas = pt.id_petugas";

// Menambahkan kondisi filter
if ($status === 'belum') {
    $sql .= " WHERE p.tgl_kembali IS NULL";
} elseif ($status === 'sudah') {
    $sql .= " WHERE p.tgl_kembali IS NOT NULL";
}

// Mengurutkan data
$sql .= " ORDER BY p.id_pinjam ASC";

// Menjalankan query
$stmt = $pdo->query($sql);
$peminjaman = $stmt->fetchAll();

// Memanggil header
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Data Peminjaman</h2>
        <p class="text-muted">Daftar transaksi peminjaman buku</p>
    </div>

    <a href="<?= BASE_URL ?>/peminjaman/tambah.php"
       class="btn btn-primary">
        + Tambah Peminjaman
    </a>
</div>

<!-- Form Filter Status -->
<form method="GET" class="mb-3 d-flex align-items-center gap-2">

    <label for="status" class="form-label mb-0">
        Filter Status:
    </label>

    <select name="status"
            id="status"
            class="form-select"
            style="max-width: 220px;"
            onchange="this.form.submit()">

        <option value="semua"
            <?= $status === 'semua' ? 'selected' : '' ?>>
            Semua Peminjaman
        </option>

        <option value="belum"
            <?= $status === 'belum' ? 'selected' : '' ?>>
            Belum Kembali
        </option>

        <option value="sudah"
            <?= $status === 'sudah' ? 'selected' : '' ?>>
            Sudah Kembali
        </option>

    </select>

    <a href="<?= BASE_URL ?>/peminjaman/index.php"
       class="btn btn-secondary btn-sm">
        Reset
    </a>

</form>

<div class="card p-3">
    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>ID Pinjam</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Denda</th>
                    <th>Petugas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($peminjaman) > 0): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($peminjaman as $row): ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td><?= e($row['id_pinjam']) ?></td>

                            <td><?= e($row['nama_anggota']) ?></td>

                            <td><?= e($row['judul_buku']) ?></td>

                            <td><?= e($row['tgl_pinjam']) ?></td>

                            <td><?= e($row['tgl_kembali'] ?? '-') ?></td>

                            <td>
                                Rp <?= number_format((int)$row['denda'], 0, ',', '.') ?>
                            </td>

                            <td><?= e($row['nama_petugas'] ?? '-') ?></td>

                            <td>
                                <?php if ($row['tgl_kembali'] !== null): ?>

                                    <span class="badge bg-success">
                                        Sudah Kembali
                                    </span>

                                <?php elseif ((int)$row['hari_terlambat'] > 0): ?>

                                    <span class="badge bg-danger">
                                        Terlambat <?= e($row['hari_terlambat']) ?> hari
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-warning text-dark">
                                        Belum Kembali
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($row['tgl_kembali'] === null): ?>
                                    <form action="<?= BASE_URL ?>/peminjaman/kembalikan.php"
                                          method="POST"
                                          onsubmit="return confirm('Apakah buku ini sudah dikembalikan?')"
                                          class="mb-2">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= e($row['id_pinjam']) ?>">

                                        <button type="submit"
                                                class="btn btn-success btn-sm">
                                            Kembalikan
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <form action="<?= BASE_URL ?>/peminjaman/hapus.php"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= e($row['id_pinjam']) ?>">

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="text-center">
                            Tidak ada data peminjaman untuk status ini.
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
