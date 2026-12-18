<?php
$p = qs('page');

switch ($p) {
    case 'tanaman':
        require __DIR__ . '/tanaman.php';
        break;

    case 'tambah-tanaman':
        require __DIR__ . '/form-tanaman.php';
        break;

    case 'hapus-tanaman':
        require __DIR__ . '/del-tanaman.php';
        break;

    case 'riwayat':
        require __DIR__ . '/riwayat.php';
        break;

    case 'tambah-catatan':
        require __DIR__ . '/form-catatan.php';
        break;

    case 'hapus-catatan':
        require __DIR__ . '/del-catatan.php';
        break;

    case 'profil':
        require __DIR__ . '/profil.php';
        break;

    default:
        require __DIR__ . '/dashboard.php';
        break;
}
