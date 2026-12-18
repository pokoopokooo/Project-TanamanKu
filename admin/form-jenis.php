<?php
$id   = (int)qs('id');
$data = null;

if ($id > 0) {
    $data = $db->get('jenis_tanaman', ['id_jenis' => $id]);
    if (!$data) {
        flash('danger', 'Data jenis tanaman tidak ditemukan.');
        redirect('./?page=jenis');
    }
}

$form   = ['nama_jenis' => $data['nama_jenis'] ?? '', 'deskripsi' => $data['deskripsi'] ?? ''];
$errors = [];

if (isset($_POST['csimpan'])) {
    csrf_check();
    $form['nama_jenis'] = post('tnama');
    $form['deskripsi']  = post('tdeskripsi');

    if ($form['nama_jenis'] === '' || mb_strlen($form['nama_jenis']) > 100) {
        $errors[] = 'Nama jenis wajib diisi (maksimal 100 karakter).';
    }
    if (mb_strlen($form['deskripsi']) > 1000) {
        $errors[] = 'Deskripsi maksimal 1000 karakter.';
    }
    if (empty($errors)) {
        $sqlCek = "SELECT id_jenis FROM jenis_tanaman WHERE nama_jenis = '" . esc($form['nama_jenis']) . "'";
        if ($id > 0) {
            $sqlCek .= " AND id_jenis <> " . $id;
        }
        if (count($db->sql($sqlCek)) > 0) {
            $errors[] = 'Nama jenis sudah ada.';
        }
    }

    if (empty($errors)) {
        if ($id > 0) {
            $ok = $db->save('jenis_tanaman', [
                'nama_jenis' => esc($form['nama_jenis']),
                'deskripsi'  => esc($form['deskripsi']),
            ], ['id_jenis' => $id]);
        } else {
            $ok = $db->insert('jenis_tanaman', [
                'nama_jenis' => $form['nama_jenis'],
                'deskripsi'  => $form['deskripsi'],
            ]);
        }
        if ($ok) {
            flash('success', 'Data jenis tanaman berhasil disimpan.');
            redirect('./?page=jenis');
        }
        $errors[] = 'Data gagal disimpan.';
    }
}

$judul = $id > 0 ? 'Edit Jenis Tanaman' : 'Tambah Jenis Tanaman';
page_open($judul, [['Jenis Tanaman', './?page=jenis'], [$judul]]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Masukkan Data Jenis Tanaman</h3></div>
  <div class="card-body">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
    <?php endif; ?>
    <form action="./?page=tambah-jenis<?= $id > 0 ? '&id=' . $id : '' ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="tnama">Nama jenis</label>
        <input type="text" id="tnama" name="tnama" class="form-control" maxlength="100" value="<?= e($form['nama_jenis']) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label" for="tdeskripsi">Deskripsi</label>
        <textarea id="tdeskripsi" name="tdeskripsi" class="form-control" rows="3" maxlength="1000"><?= e($form['deskripsi']) ?></textarea>
      </div>
      <input type="submit" name="csimpan" class="btn btn-success" value="Simpan">
      <a href="./?page=jenis" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
<?php page_close();
