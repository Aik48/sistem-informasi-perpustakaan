
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Proses hanya boleh melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// Mengambil ID peminjaman
$id = (int) ($_POST['id'] ?? 0);

try {
    // Memulai transaksi database
    $pdo->beginTransaction();

    // Mengambil data peminjaman
    $stmt = $pdo->prepare(
        "SELECT kode_buku, tgl_kembali
         FROM peminjaman
         WHERE id_pinjam = ?
         FOR UPDATE"
    );
    $stmt->execute([$id]);
    $peminjaman = $stmt->fetch();

    // Memastikan data tersedia
    if (!$peminjaman) {
        throw new RuntimeException(
            'Data peminjaman tidak ditemukan.'
        );
    }

    // Jika belum dikembalikan, stok buku dipulihkan
    if ($peminjaman['tgl_kembali'] === null) {
        $stmtStok = $pdo->prepare(
            "UPDATE buku
             SET stok = stok + 1
             WHERE kode_buku = ?"
        );
        $stmtStok->execute([$peminjaman['kode_buku']]);
    }

    // Menghapus data peminjaman
    $stmtHapus = $pdo->prepare(
        "DELETE FROM peminjaman
         WHERE id_pinjam = ?"
    );
    $stmtHapus->execute([$id]);

    // Menyimpan perubahan
    $pdo->commit();

    set_flash('success', 'Data peminjaman berhasil dihapus.');

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;

} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('danger', $e->getMessage());
}

// Kembali ke halaman peminjaman
redirect('index.php');
