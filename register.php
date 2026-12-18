<?php
require_once 'config.php';
require_once 'helpers.php';

if (!empty($_SESSION['id_user']) && !empty($_SESSION['role'])) {
    redirect('./' . $_SESSION['role'] . '/');
}

$errors = [];
$nama   = '';
$email  = '';

if (isset($_POST['cdaftar'])) {
    csrf_check();

    $nama  = post('tnama');
    $email = strtolower(post('temail'));
    $pass  = isset($_POST['tpass']) && is_string($_POST['tpass']) ? $_POST['tpass'] : '';
    $pass2 = isset($_POST['tpass2']) && is_string($_POST['tpass2']) ? $_POST['tpass2'] : '';

    if ($nama === '' || mb_strlen($nama) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Format email tidak valid.';
    }
    if (strlen($pass) < 6) {
        $errors[] = 'Password minimal 6 karakter.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    $db = new Database();
    if (empty($errors) && $db->countWhere('users', ['email' => esc($email)]) > 0) {
        $errors[] = 'Email sudah terdaftar. Gunakan email lain atau masuk.';
    }

    if (empty($errors)) {
        $ok = $db->insert('users', [
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($pass, PASSWORD_DEFAULT),
            'role'     => 'user',
            'status'   => 'aktif',
        ]);
        if ($ok) {
            flash('success', 'Pendaftaran berhasil. Silakan masuk.');
            redirect('./');
        }
        $errors[] = 'Pendaftaran gagal disimpan. Coba lagi.';
    }
}

$base      = './';
$title     = 'Daftar';
$bodyClass = 'login-page bg-body-secondary';
require 'partials/head.php';
?>
    <main class="login-box">
      <h1 class="login-logo">
        <a href="./"><img src="<?= e($base) ?>assets/img/logo.png" alt="" width="48" height="48" class="rounded-3 me-1"> <b><?= e(APP_NAME) ?></b></a>
      </h1>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Buat akun baru</p>

          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
              <ul class="mb-0 ps-3"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul>
            </div>
          <?php endif; ?>

          <form action="register.php" method="post">
            <?= csrf_field() ?>
            <div class="input-group mb-3">
              <input type="text" class="form-control" placeholder="Nama lengkap" name="tnama" value="<?= e($nama) ?>" maxlength="100" required />
              <div class="input-group-text"><span class="bi bi-person"></span></div>
            </div>
            <div class="input-group mb-3">
              <input type="email" class="form-control" placeholder="Email" name="temail" value="<?= e($email) ?>" maxlength="100" required />
              <div class="input-group-text"><span class="bi bi-envelope"></span></div>
            </div>
            <div class="input-group mb-3">
              <input type="password" class="form-control" placeholder="Password (min. 6 karakter)" name="tpass" minlength="6" required />
              <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>
            <div class="input-group mb-3">
              <input type="password" class="form-control" placeholder="Ulangi password" name="tpass2" minlength="6" required />
              <div class="input-group-text"><span class="bi bi-lock"></span></div>
            </div>
            <div class="d-grid gap-2">
              <input type="submit" class="btn btn-success" name="cdaftar" value="Daftar">
            </div>
          </form>

          <p class="mb-0 mt-3"><a href="./" class="text-center">Sudah punya akun? Masuk</a></p>
        </div>
      </div>
    </main>
<?php require 'partials/scripts.php'; ?>
