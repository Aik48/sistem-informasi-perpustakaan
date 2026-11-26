
<?php
// Menghubungkan database dan fungsi pendukung
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Memastikan penghapusan dilakukan melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/anggota/index.php');
}

// Mengambil ID anggota
$id_anggota = trim($_POST['id_anggota'] ?? '');

if ($id_anggota === '') {
    set_flash('danger', 'ID anggota tidak ditemukan.');
    redirect(BASE_URL . '/anggota/index.php');
}

try {
    // Memeriksa apakah anggota memiliki riwayat peminjaman
    $stmt = $pdo->prepare(
        "SELECT COUNT(*) FROM peminjaman
         WHERE id_anggota = :id_anggota"
    );

    $stmt->execute([
        ':id_anggota' => $id_anggota
    ]);

    $jumlah_peminjaman = (int) $stmt->fetchColumn();

    // Anggota yang memiliki riwayat peminjaman tidak boleh dihapus
    if ($jumlah_peminjaman > 0) {
        set_flash(
            'danger',
            'Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.'
        );
        redirect(BASE_URL . '/anggota/index.php');
    }

    // Menghapus anggota jika tidak memiliki riwayat peminjaman
    $stmt = $pdo->prepare(
        "DELETE FROM anggota WHERE id_anggota = :id_anggota"
    );

    $stmt->execute([
        ':id_anggota' => $id_anggota
    ]);

    if ($stmt->rowCount() > 0) {
        set_flash('success', 'Anggota berhasil dihapus.');
    } else {
        set_flash('warning', 'Data anggota tidak ditemukan.');
    }

} catch (PDOException $e) {
    // Menangani kesalahan relasi database
    if ($e->getCode() === '23000') {
        set_flash(
            'danger',
            'Anggota tidak dapat dihapus karena masih memiliki relasi dengan data lain.'
        );
    } else {
        set_flash('danger', 'Terjadi kesalahan saat menghapus anggota.');
    }
}

// Kembali ke halaman Data Anggota
redirect(BASE_URL . '/anggota/index.php');
