<?php
ob_start();
require_once '../config.php';
require_once '../helpers.php';

$db = new Database();
$me = auth_guard($db, 'admin');

$base  = '../';
$title = 'Panel Admin';
$menu  = [
    ['page' => '',      'icon' => 'bi-speedometer2', 'label' => 'Dashboard'],
    ['page' => 'jenis', 'icon' => 'bi-tags',         'label' => 'Jenis Tanaman', 'match' => ['tambah-jenis']],
    ['page' => 'user',  'icon' => 'bi-people',       'label' => 'Data User'],
    ['page' => 'profil','icon' => 'bi-person-gear',  'label' => 'Profil'],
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
