
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Proses hanya boleh dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

// Mengambil ID peminjaman
$id = (int) ($_POST['id'] ?? 0);

try {
    // Memulai transaksi database
    $pdo->beginTransaction();

    // Mengambil data peminjaman dan mengunci baris
    $stmt = $pdo->prepare(
        "SELECT kode_buku, tgl_pinjam, tgl_kembali
         FROM peminjaman
         WHERE id_pinjam = ?
         FOR UPDATE"
    );
    $stmt->execute([$id]);
    $peminjaman = $stmt->fetch();

    // Memastikan transaksi tersedia dan belum dikembalikan
    if (!$peminjaman || $peminjaman['tgl_kembali'] !== null) {
        throw new RuntimeException(
            'Transaksi tidak ditemukan atau sudah dikembalikan.'
        );
    }

    // Menghitung denda keterlambatan
    // Batas peminjaman 7 hari, denda Rp1.000 per hari
    $stmtDenda = $pdo->prepare(
        "SELECT GREATEST(DATEDIFF(CURDATE(), tgl_pinjam) - 7, 0) * 1000
         FROM peminjaman
         WHERE id_pinjam = ?"
    );
    $stmtDenda->execute([$id]);
    $denda = (int) $stmtDenda->fetchColumn();

    // Memperbarui tanggal pengembalian dan denda
    $stmtUpdate = $pdo->prepare(
        "UPDATE peminjaman
         SET tgl_kembali = CURDATE(), denda = ?
         WHERE id_pinjam = ?"
    );
    $stmtUpdate->execute([$denda, $id]);

    // Menambah stok buku setelah dikembalikan
    $stmtStok = $pdo->prepare(
        "UPDATE buku
         SET stok = stok + 1
         WHERE kode_buku = ?"
    );
    $stmtStok->execute([$peminjaman['kode_buku']]);

    // Menyimpan seluruh perubahan
    $pdo->commit();

    set_flash('success', 'Buku berhasil dikembalikan.');

} catch (PDOException $e) {
    // Membatalkan perubahan jika terjadi kesalahan database
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $e;

} catch (RuntimeException $e) {
    // Membatalkan perubahan jika aturan tidak terpenuhi
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    set_flash('danger', $e->getMessage());
}

// Kembali ke halaman peminjaman
redirect('index.php');
