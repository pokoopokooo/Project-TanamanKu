<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('./?page=tanaman');
}
csrf_check();

$uid = (int)$me['id_user'];
$idT = (int)post('tanaman');
$idC = (int)post('id');

$t = $idT > 0 ? $db->get('tanaman', ['id_tanaman' => $idT, 'id_user' => $uid]) : false;
if (!$t) {
    flash('danger', 'Data tanaman tidak ditemukan.');
    redirect('./?page=tanaman');
}

$c = $idC > 0 ? $db->get('catatan_perkembangan', ['id_catatan' => $idC, 'id_tanaman' => $idT]) : false;
if ($c && $db->del('catatan_perkembangan', ['id_catatan' => $idC, 'id_tanaman' => $idT]) > 0) {
    hapus_file('catatan', $c['foto']);
    flash('success', 'Catatan berhasil dihapus.');
} else {
    flash('danger', 'Catatan tidak ditemukan.');
}
redirect('./?page=riwayat&id=' . $idT);
