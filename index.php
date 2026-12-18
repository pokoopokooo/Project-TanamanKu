<?php
require_once 'config.php';
require_once 'helpers.php';

if (!empty($_SESSION['id_user']) && !empty($_SESSION['role'])) {
    redirect('./' . $_SESSION['role'] . '/');
}

$error = '';

if (isset($_POST['clogin'])) {
    csrf_check();

    $temail = strtolower(post('temail'));
    $tpass  = isset($_POST['tpass']) && is_string($_POST['tpass']) ? $_POST['tpass'] : '';

    $db = new Database();
    $d  = $db->get('users', ['email' => esc($temail)]);

    if ($d && password_verify($tpass, $d['password'])) {
        if ($d['status'] !== 'aktif') {
            $error = 'Akun Anda dinonaktifkan. Hubungi administrator.';
        } else {
            session_regenerate_id(true);
            $_SESSION['id_user'] = (int)$d['id_user'];
            $_SESSION['role']    = $d['role'];
            $_SESSION['nama']    = $d['nama'];
            redirect('./' . $d['role'] . '/');
        }
    } else {
        $error = 'Email atau password salah!';
    }
}

$base      = './';
$title     = 'Masuk';
$bodyClass = 'login-page bg-body-secondary';
require 'partials/head.php';
?>
    <main class="login-box">
      <h1 class="login-logo">
        <a href="./"><img src="<?= e($base) ?>assets/img/logo.png" alt="" width="48" height="48" class="rounded-3 me-1"> <b><?= e(APP_NAME) ?></b></a>
      </h1>
      <div class="card">
        <div class="card-body login-card-body">
          <p class="login-box-msg">Masuk untuk mencatat perkembangan tanaman Anda</p>

          <?php flash_show(); ?>
          <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
          <?php endif; ?>

          <form action="./" method="post">
            <?= csrf_field() ?>
            <label class="visually-hidden" for="loginEmail">Email</label>
            <div class="input-group mb-3">
              <input id="loginEmail" type="email" class="form-control" placeholder="Email" name="temail"
                     value="<?= e(post('temail')) ?>" required autofocus />
              <div class="input-group-text"><span class="bi bi-envelope"></span></div>
            </div>
            <label class="visually-hidden" for="loginPassword">Password</label>
            <div class="input-group mb-3">
              <input id="loginPassword" type="password" class="form-control" placeholder="Password" name="tpass" required />
              <div class="input-group-text"><span class="bi bi-lock-fill"></span></div>
            </div>
            <div class="d-grid gap-2">
              <input type="submit" class="btn btn-success" name="clogin" value="Masuk">
            </div>
          </form>

          <p class="mb-0 mt-3">
            <a href="register.php" class="text-center">Belum punya akun? Daftar</a>
          </p>
        </div>
      </div>
    </main>
<?php require 'partials/scripts.php'; ?>
