<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('./?page=user');
}
csrf_check();

$id = (int)post('id');
$u  = $id > 0 ? $db->get('users', ['id_user' => $id]) : false;

if (!$u) {
    flash('danger', 'User tidak ditemukan.');
} elseif ($u['role'] === 'admin' || (int)$u['id_user'] === (int)$me['id_user']) {
    flash('danger', 'Akun admin tidak bisa dinonaktifkan.');
} else {
    $baru = $u['status'] === 'aktif' ? 'nonaktif' : 'aktif';
    if ($db->save('users', ['status' => $baru], ['id_user' => $id])) {
        flash('success', 'Akun ' . $u['nama'] . ' sekarang ' . $baru . '.');
    } else {
        flash('danger', 'Status gagal diubah.');
    }
}
redirect('./?page=user');
