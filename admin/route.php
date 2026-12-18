<?php
$p = qs('page');

switch ($p) {
    case 'jenis':
        require __DIR__ . '/jenis.php';
        break;

    case 'tambah-jenis':
        require __DIR__ . '/form-jenis.php';
        break;

    case 'hapus-jenis':
        require __DIR__ . '/del-jenis.php';
        break;

    case 'user':
        require __DIR__ . '/user.php';
        break;

    case 'status-user':
        require __DIR__ . '/status-user.php';
        break;

    case 'profil':
        require __DIR__ . '/../user/profil.php';
        break;

    default:
        require __DIR__ . '/dashboard.php';
        break;
}
