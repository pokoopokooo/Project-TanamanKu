<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('./?page=jenis');
}
csrf_check();

$id = (int)post('id');
if ($id > 0) {
    $pakai = $db->countWhere('tanaman', ['id_jenis' => $id]);
    if ($pakai > 0) {
        flash('danger', "Jenis tidak bisa dihapus karena masih dipakai $pakai tanaman.");
    } elseif ($db->del('jenis_tanaman', ['id_jenis' => $id]) > 0) {
        flash('success', 'Jenis tanaman berhasil dihapus.');
    } else {
        flash('danger', 'Data tidak ditemukan.');
    }
}
redirect('./?page=jenis');
