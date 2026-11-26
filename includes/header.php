
<?php
require_once __DIR__ . '/functions.php';

$page_title = $page_title ?? 'Sistem Informasi Perpustakaan';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
            Perpustakaan
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="<?= BASE_URL ?>/index.php">Beranda</a>
            <a class="nav-link" href="<?= BASE_URL ?>/buku/index.php">Data Buku</a>
            <a class="nav-link" href="<?= BASE_URL ?>/peminjaman/index.php">
                Peminjaman
            </a>
            <a class="nav-link" href="<?= BASE_URL ?>/anggota/index.php">
                Data Anggota
            </a>
        </div>
    </div>
</nav>

<main class="container py-4">

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>
