<?php
$uid  = (int)$me['id_user'];
$id   = (int)qs('id');
$data = null;

if ($id > 0) {
    $data = $db->get('tanaman', ['id_tanaman' => $id, 'id_user' => $uid]);
    if (!$data) {
        flash('danger', 'Data tanaman tidak ditemukan.');
        redirect('./?page=tanaman');
    }
}

$jenisList = $db->sql("SELECT id_jenis, nama_jenis FROM jenis_tanaman ORDER BY nama_jenis");
$jenisIds  = array_map('intval', array_column($jenisList, 'id_jenis'));

$form = [
    'nama_tanaman'  => $data['nama_tanaman'] ?? '',
    'id_jenis'      => $data['id_jenis'] ?? '',
    'lokasi'        => $data['lokasi'] ?? 'rumah',
    'tanggal_tanam' => $data['tanggal_tanam'] ?? date('Y-m-d'),
    'keterangan'    => $data['keterangan'] ?? '',
];
$errors = [];

if (isset($_POST['csimpan'])) {
    csrf_check();
    $form['nama_tanaman']  = post('tnama');
    $form['id_jenis']      = post('tjenis');
    $form['lokasi']        = post('tlokasi');
    $form['tanggal_tanam'] = post('ttanggal');
    $form['keterangan']    = post('tketerangan');

    if ($form['nama_tanaman'] === '' || mb_strlen($form['nama_tanaman']) > 100) {
        $errors[] = 'Nama tanaman wajib diisi (maksimal 100 karakter).';
    }
    if (!in_array((int)$form['id_jenis'], $jenisIds, true)) {
        $errors[] = 'Pilih jenis tanaman yang valid.';
    }
    if (!in_array($form['lokasi'], LOKASI_LIST, true)) {
        $errors[] = 'Lokasi harus rumah atau kebun.';
    }
    if (!valid_date($form['tanggal_tanam']) || $form['tanggal_tanam'] > date('Y-m-d')) {
        $errors[] = 'Tanggal tanam tidak valid (tidak boleh di masa depan).';
    } elseif ($id > 0) {
        $r = $db->sql("SELECT MIN(tanggal_catat) AS m FROM catatan_perkembangan WHERE id_tanaman = $id");
        if (!empty($r[0]['m']) && $form['tanggal_tanam'] > $r[0]['m']) {
            $errors[] = 'Tanggal tanam tidak boleh setelah catatan pertama (' . tgl_indo($r[0]['m']) . ').';
        }
    }
    if (mb_strlen($form['keterangan']) > 1000) {
        $errors[] = 'Keterangan maksimal 1000 karakter.';
    }

    $foto = null;
    if (empty($errors)) {
        $errUp = '';
        $foto  = upload_gambar('tfoto', 'tanaman', $errUp);
        if ($errUp !== '') {
            $errors[] = $errUp;
        }
    }

    if (empty($errors)) {
        if ($id > 0) {
            $set = [
                'id_jenis'      => (int)$form['id_jenis'],
                'nama_tanaman'  => esc($form['nama_tanaman']),
                'lokasi'        => $form['lokasi'],
                'tanggal_tanam' => $form['tanggal_tanam'],
                'keterangan'    => esc($form['keterangan']),
            ];
            if ($foto !== null) {
                $set['foto'] = $foto;
            }
            $ok = $db->save('tanaman', $set, ['id_tanaman' => $id, 'id_user' => $uid]);
            if ($ok && $foto !== null) {
                hapus_file('tanaman', $data['foto']);
            }
        } else {
            $ok = $db->insert('tanaman', [
                'id_user'       => $uid,
                'id_jenis'      => (int)$form['id_jenis'],
                'nama_tanaman'  => $form['nama_tanaman'],
                'lokasi'        => $form['lokasi'],
                'tanggal_tanam' => $form['tanggal_tanam'],
                'foto'          => $foto,
                'keterangan'    => $form['keterangan'],
            ]);
        }
        if ($ok) {
            flash('success', 'Data tanaman berhasil disimpan.');
            redirect('./?page=tanaman');
        }
        if ($foto !== null) {
            hapus_file('tanaman', $foto);
        }
        $errors[] = 'Data gagal disimpan.';
    }
}

$judul = $id > 0 ? 'Edit Tanaman' : 'Tambah Tanaman';
page_open($judul, [['Tanaman Saya', './?page=tanaman'], [$judul]]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Masukkan Data Tanaman</h3></div>
  <div class="card-body">
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er) echo '<li>' . e($er) . '</li>'; ?></ul></div>
    <?php endif; ?>
    <form action="./?page=tambah-tanaman<?= $id > 0 ? '&id=' . $id : '' ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label" for="tnama">Nama tanaman</label>
          <input type="text" id="tnama" name="tnama" class="form-control" maxlength="100" value="<?= e($form['nama_tanaman']) ?>" placeholder="mis. Cabai rawit depan rumah" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="tjenis">Jenis tanaman</label>
          <select id="tjenis" name="tjenis" class="form-select" required>
            <option value="">-- pilih jenis --</option>
            <?php foreach ($jenisList as $j): ?>
              <option value="<?= (int)$j['id_jenis'] ?>"<?= (int)$form['id_jenis'] === (int)$j['id_jenis'] ? ' selected' : '' ?>><?= e($j['nama_jenis']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="tlokasi">Lokasi</label>
          <select id="tlokasi" name="tlokasi" class="form-select" required>
            <?php foreach (LOKASI_LIST as $l): ?>
              <option value="<?= e($l) ?>"<?= $form['lokasi'] === $l ? ' selected' : '' ?>><?= e(ucfirst($l)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label" for="ttanggal">Tanggal tanam</label>
          <input type="date" id="ttanggal" name="ttanggal" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= e($form['tanggal_tanam']) ?>" required>
        </div>
      </div>
      <div class="mb-3">
        <label class="form-label" for="tketerangan">Keterangan</label>
        <textarea id="tketerangan" name="tketerangan" class="form-control" rows="3" maxlength="1000" placeholder="Media tanam, cara perawatan, dll."><?= e($form['keterangan']) ?></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label" for="tfoto">Foto tanaman <small class="text-body-secondary">(opsional, JPG/PNG/WEBP, maks. 2 MB)</small></label>
        <input type="file" id="tfoto" name="tfoto" class="form-control" accept="image/jpeg,image/png,image/webp">
        <?php if ($data && !empty($data['foto'])): ?>
          <div class="mt-2"><img src="../uploads/tanaman/<?= e($data['foto']) ?>" width="120" class="rounded" alt="Foto saat ini"><br><small class="text-body-secondary">Foto saat ini — unggah file baru untuk menggantinya.</small></div>
        <?php endif; ?>
      </div>
      <input type="submit" name="csimpan" class="btn btn-success" value="Simpan">
      <a href="./?page=tanaman" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
<?php page_close();
