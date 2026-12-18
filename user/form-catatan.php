<?php
$uid = (int)$me['id_user'];
$idT = (int)qs('tanaman');
$idC = (int)qs('id');

$t = $idT > 0 ? $db->get('tanaman', ['id_tanaman' => $idT, 'id_user' => $uid]) : false;
if (!$t) {
    flash('danger', 'Data tanaman tidak ditemukan.');
    redirect('./?page=tanaman');
}

$c = null;
if ($idC > 0) {
    $c = $db->get('catatan_perkembangan', ['id_catatan' => $idC, 'id_tanaman' => $idT]);
    if (!$c) {
        flash('danger', 'Data catatan tidak ditemukan.');
        redirect('./?page=riwayat&id=' . $idT);
    }
}

$form = [
    'tanggal_catat' => $c['tanggal_catat'] ?? date('Y-m-d'),
    'tinggi_cm'     => $c ? $c['tinggi_cm'] : '',
    'jumlah_daun'   => $c ? $c['jumlah_daun'] : '',
    'kondisi'       => $c['kondisi'] ?? 'sehat',
    'catatan'       => $c['catatan'] ?? '',
];
$errors = [];

if (isset($_POST['csimpan'])) {
    csrf_check();
    $form['tanggal_catat'] = post('ttanggal');
    $form['tinggi_cm']     = str_replace(',', '.', post('ttinggi'));
    $form['jumlah_daun']   = post('tdaun');
    $form['kondisi']       = post('tkondisi');
    $form['catatan']       = post('tcatatan');

    if (!valid_date($form['tanggal_catat']) || $form['tanggal_catat'] > date('Y-m-d')) {
        $errors[] = 'Tanggal catatan tidak valid (tidak boleh di masa depan).';
    } elseif ($form['tanggal_catat'] < $t['tanggal_tanam']) {
        $errors[] = 'Tanggal catatan tidak boleh sebelum tanggal tanam (' . tgl_indo($t['tanggal_tanam']) . ').';
    }
    if (!is_numeric($form['tinggi_cm']) || (float)$form['tinggi_cm'] < 0 || (float)$form['tinggi_cm'] > 9999.99) {
        $errors[] = 'Tinggi tanaman harus angka 0 - 9999,99 cm.';
    }
    if (!ctype_digit($form['jumlah_daun']) || (int)$form['jumlah_daun'] > 1000000) {
        $errors[] = 'Jumlah daun harus bilangan bulat 0 atau lebih.';
    }
    if (!in_array($form['kondisi'], KONDISI_LIST, true)) {
        $errors[] = 'Pilih kondisi tanaman yang valid.';
    }
    if (mb_strlen($form['catatan']) > 1000) {
        $errors[] = 'Catatan maksimal 1000 karakter.';
    }

    $foto = null;
    if (empty($errors)) {
        $errUp = '';
        $foto  = upload_gambar('tfoto', 'catatan', $errUp);
        if ($errUp !== '') {
            $errors[] = $errUp;
        }
    }

    if (empty($errors)) {
        $tinggi = number_format((float)$form['tinggi_cm'], 2, '.', '');
        if ($idC > 0) {
            $set = [
                'tanggal_catat' => $form['tanggal_catat'],
                'tinggi_cm'     => $tinggi,
                'jumlah_daun'   => (int)$form['jumlah_daun'],
                'kondisi'       => $form['kondisi'],
                'catatan'       => esc($form['catatan']),
            ];
            if ($foto !== null) {
                $set['foto'] = $foto;
            }
            $ok = $db->save('catatan_perkembangan', $set, ['id_catatan' => $idC, 'id_tanaman' => $idT]);
            if ($ok && $foto !== null) {
                hapus_file('catatan', $c['foto']);
            }
        } else {
            $ok = $db->insert('catatan_perkembangan', [
                'id_tanaman'    => $idT,
                'tanggal_catat' => $form['tanggal_catat'],
                'tinggi_cm'     => $tinggi,
                'jumlah_daun'   => (int)$form['jumlah_daun'],
                'kondisi'       => $form['kondisi'],
                'catatan'       => $form['catatan'],
                'foto'          => $foto,
            ]);
        }
        if ($ok) {
            flash('success', 'Catatan perkembangan berhasil disimpan.');
            redirect('./?page=riwayat&id=' . $idT);
        }
        if ($foto !== null) {
            hapus_file('catatan', $foto);
        }
        $errors[] = 'Catatan gagal disimpan.';
    }
}

$judul = $idC > 0 ? 'Edit Catatan' : 'Tambah Catatan';
page_open($judul . ': ' . $t['nama_tanaman'], [
    ['Tanaman Saya', './?page=tanaman'],
    ['Riwayat', './?page=riwayat&id=' . $idT],
    [$judul],
]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Catatan perkembangan — <?= e($t['nama_tanaman']) ?></h3></div>
  <div class="card-body">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
    <?php endif; ?>
    <form action="./?page=tambah-catatan&tanaman=<?= $idT ?><?= $idC > 0 ? '&id=' . $idC : '' ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="row">
        <div class="col-md-6 col-lg-3 mb-3">
          <label class="form-label" for="ttanggal">Tanggal</label>
          <input type="date" id="ttanggal" name="ttanggal" class="form-control" min="<?= e($t['tanggal_tanam']) ?>" max="<?= date('Y-m-d') ?>" value="<?= e($form['tanggal_catat']) ?>" required>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
          <label class="form-label" for="ttinggi">Tinggi (cm)</label>
          <input type="number" id="ttinggi" name="ttinggi" class="form-control" min="0" max="9999.99" step="0.01" value="<?= e($form['tinggi_cm']) ?>" required>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
          <label class="form-label" for="tdaun">Jumlah daun</label>
          <input type="number" id="tdaun" name="tdaun" class="form-control" min="0" step="1" value="<?= e($form['jumlah_daun']) ?>" required>
        </div>
        <div class="col-md-6 col-lg-3 mb-3">
          <label class="form-label" for="tkondisi">Kondisi</label>
          <select id="tkondisi" name="tkondisi" class="form-select" required>
            <?php foreach (KONDISI_LIST as $k): ?>
              <option value="<?= e($k) ?>"<?= $form['kondisi'] === $k ? ' selected' : '' ?>><?= e(ucfirst($k)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="tcatatan">Catatan</label>
        <textarea id="tcatatan" name="tcatatan" class="form-control" rows="3" maxlength="1000" placeholder="Perawatan yang dilakukan, perubahan yang terlihat, dll."><?= e($form['catatan']) ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label" for="tfoto">Foto <small class="text-body-secondary">(opsional, JPG/PNG/WEBP, maks. 2 MB)</small></label>
        <input type="file" id="tfoto" name="tfoto" class="form-control" accept="image/jpeg,image/png,image/webp">
        <?php if ($c && !empty($c['foto'])): ?>
          <div class="mt-2"><img src="../uploads/catatan/<?= e($c['foto']) ?>" width="120" class="rounded" alt="Foto saat ini"><br><small class="text-body-secondary">Foto saat ini — unggah file baru untuk menggantinya.</small></div>
        <?php endif; ?>
      </div>
      <input type="submit" name="csimpan" class="btn btn-success" value="Simpan">
      <a href="./?page=riwayat&id=<?= $idT ?>" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
<?php page_close();
