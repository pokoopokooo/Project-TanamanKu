<?php
ob_start();
require_once '../config.php';
require_once '../helpers.php';

$db = new Database();
$me = auth_guard($db, 'user');

$base  = '../';
$title = 'Panel User';
$menu  = [
    ['page' => '',        'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
    ['page' => 'tanaman', 'icon' => 'bi-flower2',      'label' => 'Tanaman Saya', 'match' => ['tambah-tanaman', 'riwayat', 'tambah-catatan']],
    ['page' => 'profil',  'icon' => 'bi-person-gear',  'label' => 'Profil'],
];

require '../partials/top.php';
try {
    require __DIR__ . '/route.php';
} catch (Throwable $ex) {
    error_log('[TanamanKu] ' . $ex->getMessage());
    echo '<main class="app-main"><div class="app-content"><div class="container-fluid pt-3">'
       . '<div class="alert alert-danger">Terjadi kesalahan pada server. Coba lagi atau hubungi administrator.</div>'
       . '</div></div></main>';
}
require '../partials/bottom.php';
