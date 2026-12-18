<?php
$uid    = (int)$me['id_user'];
$form   = ['nama' => $me['nama'], 'email' => $me['email']];
$errors = [];

if (isset($_POST['csimpan'])) {
    csrf_check();
    $form['nama']  = post('tnama');
    $form['email'] = strtolower(post('temail'));
    $lama  = isset($_POST['tpass_lama']) && is_string($_POST['tpass_lama']) ? $_POST['tpass_lama'] : '';
    $baru  = isset($_POST['tpass_baru']) && is_string($_POST['tpass_baru']) ? $_POST['tpass_baru'] : '';
    $baru2 = isset($_POST['tpass_baru2']) && is_string($_POST['tpass_baru2']) ? $_POST['tpass_baru2'] : '';

    if ($form['nama'] === '' || mb_strlen($form['nama']) > 100) {
        $errors[] = 'Nama wajib diisi (maksimal 100 karakter).';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 100) {
        $errors[] = 'Format email tidak valid.';
    } else {
        $dobel = $db->sql("SELECT id_user FROM users WHERE email = '" . esc($form['email']) . "' AND id_user <> $uid");
        if (count($dobel) > 0) {
            $errors[] = 'Email sudah dipakai akun lain.';
        }
    }

    $gantiPass = ($lama !== '' || $baru !== '' || $baru2 !== '');
    if ($gantiPass) {
        if (!password_verify($lama, $me['password'])) {
            $errors[] = 'Password lama salah.';
        }
        if (strlen($baru) < 6) {
            $errors[] = 'Password baru minimal 6 karakter.';
        }
        if ($baru !== $baru2) {
            $errors[] = 'Konfirmasi password baru tidak sama.';
        }
    }

    $foto = null;
    if (empty($errors)) {
        $errUp = '';
        $foto  = upload_gambar('tfoto', 'profil', $errUp);
        if ($errUp !== '') {
            $errors[] = $errUp;
        }
    }

    if (empty($errors)) {
        $set = ['nama' => esc($form['nama']), 'email' => esc($form['email'])];
        if ($gantiPass) {
            $set['password'] = esc(password_hash($baru, PASSWORD_DEFAULT));
        }
        if ($foto !== null) {
            $set['foto_profil'] = $foto;
        }
        if ($db->save('users', $set, ['id_user' => $uid])) {
            if ($foto !== null) {
                hapus_file('profil', $me['foto_profil']);
            }
            flash('success', 'Profil berhasil diperbarui.');
            redirect('./?page=profil');
        }
        if ($foto !== null) {
            hapus_file('profil', $foto);
        }
        $errors[] = 'Profil gagal disimpan.';
    }
}

page_open('Profil', [['Profil']]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Data Akun</h3></div>
  <div class="card-body">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
    <?php endif; ?>
    <form action="./?page=profil" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="tnama">Nama</label>
          <input type="text" id="tnama" name="tnama" class="form-control" maxlength="100" value="<?= e($form['nama']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="temail">Email</label>
          <input type="email" id="temail" name="temail" class="form-control" maxlength="100" value="<?= e($form['email']) ?>" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="tfoto">Foto profil <small class="text-body-secondary">(opsional, JPG/PNG/WEBP, maks. 2 MB)</small></label>
        <input type="file" id="tfoto" name="tfoto" class="form-control" accept="image/jpeg,image/png,image/webp">
        <?php if (!empty($me['foto_profil'])): ?>
          <div class="mt-2"><img src="../uploads/profil/<?= e($me['foto_profil']) ?>" width="90" height="90" class="rounded-circle" style="object-fit:cover" alt="Foto profil saat ini"></div>
        <?php endif; ?>
      </div>

      <hr>
      <p class="text-body-secondary mb-2">Ganti password (kosongkan bila tidak ingin mengganti)</p>
      <div class="row">
        <div class="col-md-4 mb-3">
          <label class="form-label" for="tpass_lama">Password lama</label>
          <input type="password" id="tpass_lama" name="tpass_lama" class="form-control" autocomplete="current-password">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label" for="tpass_baru">Password baru</label>
          <input type="password" id="tpass_baru" name="tpass_baru" class="form-control" minlength="6" autocomplete="new-password">
        </div>
        <div class="col-md-4 mb-3">
          <label class="form-label" for="tpass_baru2">Ulangi password baru</label>
          <input type="password" id="tpass_baru2" name="tpass_baru2" class="form-control" minlength="6" autocomplete="new-password">
        </div>
      </div>
      <input type="submit" name="csimpan" class="btn btn-success" value="Simpan">
    </form>
  </div>
</div>
<?php page_close();
