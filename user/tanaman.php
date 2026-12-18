<?php
$uid    = (int)$me['id_user'];
$q      = qs('q');
$lokasi = in_array(qs('lokasi'), LOKASI_LIST, true) ? qs('lokasi') : '';

$sql = "SELECT t.*, j.nama_jenis,
          (SELECT c.kondisi   FROM catatan_perkembangan c WHERE c.id_tanaman = t.id_tanaman ORDER BY c.tanggal_catat DESC, c.id_catatan DESC LIMIT 1) AS kondisi_terakhir,
          (SELECT c.tinggi_cm FROM catatan_perkembangan c WHERE c.id_tanaman = t.id_tanaman ORDER BY c.tanggal_catat DESC, c.id_catatan DESC LIMIT 1) AS tinggi_terakhir,
          (SELECT COUNT(*)    FROM catatan_perkembangan c WHERE c.id_tanaman = t.id_tanaman) AS jml_catatan
        FROM tanaman t JOIN jenis_tanaman j ON j.id_jenis = t.id_jenis
        WHERE t.id_user = $uid";
if ($q !== '') {
    $sql .= " AND t.nama_tanaman LIKE '%" . esc($q) . "%'";
}
if ($lokasi !== '') {
    $sql .= " AND t.lokasi = '" . esc($lokasi) . "'";
}
$sql .= " ORDER BY t.id_tanaman DESC";
$data = $db->sql($sql);

page_open('Tanaman Saya', [['Tanaman Saya']]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Data Tanaman</h3></div>
  <div class="card-body">
    <div class="d-flex flex-wrap gap-2 mb-3">
      <a href="./?page=tambah-tanaman" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
      <form method="get" action="./" class="d-flex flex-wrap gap-2 ms-auto">
        <input type="hidden" name="page" value="tanaman">
        <input type="text" name="q" class="form-control" style="width:200px" placeholder="cari nama tanaman" value="<?= e($q) ?>">
        <select name="lokasi" class="form-select" style="width:140px">
          <option value="">Semua lokasi</option>
          <?php foreach (LOKASI_LIST as $l): ?>
            <option value="<?= e($l) ?>"<?= $lokasi === $l ? ' selected' : '' ?>><?= e(ucfirst($l)) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <tr>
          <th style="width:50px">No</th><th>Foto</th><th>Tanaman</th><th>Jenis</th><th>Lokasi</th>
          <th>Umur</th><th>Terakhir</th><th style="min-width:230px">Opsi</th>
        </tr>
        <?php $n = 0; foreach ($data as $d): $n++; ?>
        <tr>
          <td><?= $n ?></td>
          <td>
            <?php if (!empty($d['foto'])): ?>
              <a href="../uploads/tanaman/<?= e($d['foto']) ?>" target="_blank"><img src="../uploads/tanaman/<?= e($d['foto']) ?>" width="60" height="60" class="rounded" style="object-fit:cover" alt="Foto <?= e($d['nama_tanaman']) ?>"></a>
            <?php else: ?>
              <span class="text-body-secondary small">Tanpa foto</span>
            <?php endif; ?>
          </td>
          <td>
            <b><?= e($d['nama_tanaman']) ?></b><br>
            <small class="text-body-secondary">Ditanam <?= tgl_indo($d['tanggal_tanam']) ?></small>
          </td>
          <td><?= e($d['nama_jenis']) ?></td>
          <td><?= badge_lokasi($d['lokasi']) ?></td>
          <td><?= max(0, umur_hari($d['tanggal_tanam'])) ?> hari</td>
          <td>
            <?php if ((int)$d['jml_catatan'] > 0): ?>
              <?= angka($d['tinggi_terakhir']) ?> cm <?= badge_kondisi($d['kondisi_terakhir']) ?><br>
              <small class="text-body-secondary"><?= (int)$d['jml_catatan'] ?> catatan</small>
            <?php else: ?>
              <span class="text-body-secondary">Belum ada catatan</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="./?page=riwayat&id=<?= (int)$d['id_tanaman'] ?>" class="btn btn-info btn-sm">Riwayat</a>
            <a href="./?page=tambah-tanaman&id=<?= (int)$d['id_tanaman'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <?= btn_hapus('hapus-tanaman', ['id' => $d['id_tanaman']], 'Hapus tanaman ini beserta seluruh catatan perkembangannya?') ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if ($n === 0): ?>
        <tr><td colspan="8" class="text-center">
          <?= ($q !== '' || $lokasi !== '') ? 'Tidak ada data sesuai pencarian.' : 'Belum ada tanaman. Klik <b>Tambah</b> untuk mulai mencatat.' ?>
        </td></tr>
        <?php else: ?>
        <tr><td colspan="8" class="text-center">Ditampilkan <?= $n ?> data.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>
<?php page_close();
