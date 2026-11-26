
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Memastikan penghapusan dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/buku/index.php');
}

// Mengambil kode buku
$kode_buku = trim($_POST['kode_buku'] ?? '');

if ($kode_buku === '') {
    set_flash('danger', 'Kode buku tidak ditemukan.');
    redirect(BASE_URL . '/buku/index.php');
}

try {
    // Menghapus buku berdasarkan kode
    $stmt = $pdo->prepare(
        "DELETE FROM buku WHERE kode_buku = :kode_buku"
    );

    $stmt->execute([
        ':kode_buku' => $kode_buku
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Buku berhasil dihapus.');
    } else {
        set_flash('warning', 'Data buku tidak ditemukan.');
    }

} catch (PDOException $e) {
    // Menangani buku yang masih memiliki relasi peminjaman
    if ($e->getCode() === '23000') {
        set_flash(
            'danger',
            'Buku tidak dapat dihapus karena masih memiliki relasi dengan data lain atau riwayat peminjaman.'
        );
    } else {
        set_flash('danger', 'Terjadi kesalahan saat menghapus buku.');
    }
}

// Kembali ke halaman Data Buku
redirect(BASE_URL . '/buku/index.php');
