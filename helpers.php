<?php
const APP_NAME  = 'TanamanKu';
const APP_DEBUG = false;

error_reporting(APP_DEBUG ? E_ALL : (E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED));
ini_set('display_errors', APP_DEBUG ? '1' : '0');
date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const KONDISI_LIST = ['sehat', 'layu', 'sakit', 'mati'];
const LOKASI_LIST  = ['rumah', 'kebun'];

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function esc($v)
{
    return str_replace(['\\', "'", "\0", "\x1a"], ['\\\\', "\\'", '\\0', '\\Z'], (string)$v);
}

function post($key)
{
    return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : '';
}

function qs($key)
{
    return (isset($_GET[$key]) && is_string($_GET[$key])) ? trim($_GET[$key]) : '';
}

function redirect($url)
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Location: ' . $url);
    exit;
}

function flash($type, $msg)
{
    $_SESSION['flash'][] = [$type, $msg];
}

function flash_show()
{
    if (empty($_SESSION['flash'])) {
        return;
    }
    foreach ($_SESSION['flash'] as $f) {
        echo '<div class="alert alert-' . e($f[0]) . ' alert-dismissible fade show" role="alert">'
            . e($f[1])
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
    }
    unset($_SESSION['flash']);
}

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check()
{
    $t = isset($_POST['csrf']) && is_string($_POST['csrf']) ? $_POST['csrf'] : '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $t)) {
        http_response_code(419);
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        exit('Sesi formulir tidak valid atau kedaluwarsa. Silakan kembali dan muat ulang halaman.');
    }
}

function auth_guard($db, $role)
{
    header('Cache-Control: no-store');

    if (!empty($_SESSION['id_user'])) {
        $u = $db->get('users', ['id_user' => (int)$_SESSION['id_user']]);
        if ($u && $u['status'] === 'aktif') {
            if ($u['role'] === $role) {
                $_SESSION['role'] = $u['role'];
                $_SESSION['nama'] = $u['nama'];
                return $u;
            }
            redirect('../' . $u['role'] . '/');
        }
    }
    $_SESSION = [];
    session_regenerate_id(true);
    redirect('../index.php');
}

function valid_date($s)
{
    $d = DateTime::createFromFormat('Y-m-d', $s);
    return $d && $d->format('Y-m-d') === $s;
}

function tgl_indo($tgl)
{
    if (empty($tgl) || $tgl === '0000-00-00') {
        return '-';
    }
    $bln = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($tgl);
    return date('d', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function umur_hari($tgl)
{
    $a = new DateTime($tgl);
    $b = new DateTime(date('Y-m-d'));
    return (int)$a->diff($b)->format('%r%a');
}

function angka($n, $desimal = 2)
{
    $s = number_format((float)$n, $desimal, ',', '.');
    return rtrim(rtrim($s, '0'), ',');
}

function badge_kondisi($k)
{
    $map = ['sehat' => 'success', 'layu' => 'warning', 'sakit' => 'danger', 'mati' => 'dark'];
    if (!isset($map[$k])) {
        return '<span class="badge text-bg-secondary">-</span>';
    }
    return '<span class="badge text-bg-' . $map[$k] . '">' . e(ucfirst($k)) . '</span>';
}

function badge_lokasi($l)
{
    $cls = $l === 'kebun' ? 'success' : 'info';
    return '<span class="badge text-bg-' . $cls . '">' . e(ucfirst($l)) . '</span>';
}

function upload_gambar($key, $folder, &$error, $maxKB = 2048)
{
    $error = '';
    if (!in_array($folder, ['tanaman', 'catatan', 'profil'], true)) {
        $error = 'Folder upload tidak valid.';
        return null;
    }
    if (empty($_FILES[$key]) || $_FILES[$key]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$key];
    if ($f['error'] === UPLOAD_ERR_INI_SIZE || $f['error'] === UPLOAD_ERR_FORM_SIZE) {
        $error = "Ukuran gambar terlalu besar (maksimal $maxKB KB).";
        return null;
    }
    if ($f['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload gambar gagal (kode ' . (int)$f['error'] . ').';
        return null;
    }
    if ($f['size'] > $maxKB * 1024) {
        $error = "Ukuran gambar terlalu besar (maksimal $maxKB KB).";
        return null;
    }
    $info    = @getimagesize($f['tmp_name']);
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($allowed[$info[2]])) {
        $error = 'Format gambar harus JPG, PNG, atau WEBP.';
        return null;
    }
    $dir = __DIR__ . '/uploads/' . $folder;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $nama = bin2hex(random_bytes(8)) . '.' . $allowed[$info[2]];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $nama)) {
        $error = 'Gagal menyimpan gambar di server (cek izin folder uploads).';
        return null;
    }
    return $nama;
}

function hapus_file($folder, $nama)
{
    if (empty($nama) || !in_array($folder, ['tanaman', 'catatan', 'profil'], true)) {
        return;
    }
    $p = __DIR__ . '/uploads/' . $folder . '/' . basename($nama);
    if (is_file($p)) {
        @unlink($p);
    }
}

function page_open($title, $crumbs = [])
{
    echo '<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h1 class="mb-0 fs-3">' . e($title) . '</h1></div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb"><ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="./">Home</a></li>';
    foreach ($crumbs as $i => $c) {
        if ($i === count($crumbs) - 1 || empty($c[1])) {
            echo '<li class="breadcrumb-item active" aria-current="page">' . e($c[0]) . '</li>';
        } else {
            echo '<li class="breadcrumb-item"><a href="' . e($c[1]) . '">' . e($c[0]) . '</a></li>';
        }
    }
    echo '</ol></nav>
        </div>
      </div>
    </div>
  </div>
  <div class="app-content">
    <div class="container-fluid">';
    flash_show();
}

function page_close()
{
    echo '</div></div></main>';
}

function btn_hapus($page, $fields, $pesan = 'Yakin datanya akan dihapus?', $label = 'Hapus')
{
    $h = '<form method="post" action="./?page=' . e($page) . '" class="d-inline" onsubmit="return confirm(' . e(json_encode($pesan)) . ')">';
    $h .= csrf_field();
    foreach ($fields as $k => $v) {
        $h .= '<input type="hidden" name="' . e($k) . '" value="' . e($v) . '">';
    }
    return $h . '<button type="submit" class="btn btn-danger btn-sm">' . e($label) . '</button></form>';
}
