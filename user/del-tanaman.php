<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('./?page=tanaman');
}
csrf_check();

$uid = (int)$me['id_user'];
$id  = (int)post('id');
$t   = $id > 0 ? $db->get('tanaman', ['id_tanaman' => $id, 'id_user' => $uid]) : false;

if (!$t) {
    flash('danger', 'Data tanaman tidak ditemukan.');
} else {
    $catatan = $db->getWhere('catatan_perkembangan', ['id_tanaman' => $id]);
    if ($db->del('tanaman', ['id_tanaman' => $id, 'id_user' => $uid]) > 0) {
        hapus_file('tanaman', $t['foto']);
        foreach ($catatan as $c) {
            hapus_file('catatan', $c['foto']);
        }
        flash('success', 'Tanaman beserta catatannya berhasil dihapus.');
    } else {
        flash('danger', 'Tanaman gagal dihapus.');
    }
}
redirect('./?page=tanaman');
