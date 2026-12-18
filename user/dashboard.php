<?php
$uid   = (int)$me['id_user'];
$batas = date('Y-m-d', strtotime('-7 days'));

$totalTanaman = $db->countWhere('tanaman', ['id_user' => $uid]);
$r = $db->sql("SELECT COUNT(*) AS n FROM catatan_perkembangan c
               JOIN tanaman t ON t.id_tanaman = c.id_tanaman WHERE t.id_user = $uid");
$totalCatatan = (int)$r[0]['n'];

$perlu = $db->sql("SELECT t.id_tanaman, t.nama_tanaman, MAX(c.tanggal_catat) AS terakhir
                   FROM tanaman t LEFT JOIN catatan_perkembangan c ON c.id_tanaman = t.id_tanaman
                   WHERE t.id_user = $uid
                   GROUP BY t.id_tanaman, t.nama_tanaman
                   HAVING MAX(c.tanggal_catat) IS NULL OR MAX(c.tanggal_catat) < '$batas'
                   ORDER BY MAX(c.tanggal_catat) IS NULL DESC, MAX(c.tanggal_catat) ASC");

$terbaru = $db->sql("SELECT c.*, t.nama_tanaman FROM catatan_perkembangan c
                     JOIN tanaman t ON t.id_tanaman = c.id_tanaman
                     WHERE t.id_user = $uid
                     ORDER BY c.tanggal_catat DESC, c.id_catatan DESC LIMIT 5");

page_open('Dashboard', [['Dashboard']]);
?>
<div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2">
  <span>Halo, <b><?= e($me['nama']) ?></b>! Sudah catat perkembangan tanamanmu hari ini?</span>
  <a href="./?page=tambah-tanaman" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Tambah tanaman</a>
</div>

<div class="row">
  <div class="col-12 col-sm-4">
    <div class="info-box">
      <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-flower2"></i></span>
      <div class="info-box-content"><span class="info-box-text">Tanaman saya</span><span class="info-box-number"><?= (int)$totalTanaman ?></span></div>
    </div>
  </div>
  <div class="col-12 col-sm-4">
    <div class="info-box">
      <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-journal-text"></i></span>
      <div class="info-box-content"><span class="info-box-text">Total catatan</span><span class="info-box-number"><?= $totalCatatan ?></span></div>
    </div>
  </div>
  <div class="col-12 col-sm-4">
    <div class="info-box">
      <span class="info-box-icon text-bg-warning shadow-sm"><i class="bi bi-alarm"></i></span>
      <div class="info-box-content"><span class="info-box-text">Perlu dicatat (&gt; 7 hari)</span><span class="info-box-number"><?= count($perlu) ?></span></div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Perlu dicatat</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0 align-middle">
          <tr><th>Tanaman</th><th>Catatan terakhir</th><th></th></tr>
          <?php foreach ($perlu as $p): ?>
          <tr>
            <td><?= e($p['nama_tanaman']) ?></td>
            <td><?= $p['terakhir'] ? tgl_indo($p['terakhir']) : '<span class="text-body-secondary">Belum ada</span>' ?></td>
            <td class="text-end"><a href="./?page=tambah-catatan&tanaman=<?= (int)$p['id_tanaman'] ?>" class="btn btn-sm btn-primary">Catat</a></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($perlu)): ?><tr><td colspan="3" class="text-center">Semua tanaman sudah dicatat dalam 7 hari terakhir.</td></tr><?php endif; ?>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Catatan terbaru</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0 align-middle">
          <tr><th>Tanggal</th><th>Tanaman</th><th>Tinggi</th><th>Daun</th><th>Kondisi</th></tr>
          <?php foreach ($terbaru as $c): ?>
          <tr>
            <td class="text-nowrap"><?= tgl_indo($c['tanggal_catat']) ?></td>
            <td><a href="./?page=riwayat&id=<?= (int)$c['id_tanaman'] ?>"><?= e($c['nama_tanaman']) ?></a></td>
            <td class="text-nowrap"><?= angka($c['tinggi_cm']) ?> cm</td>
            <td><?= (int)$c['jumlah_daun'] ?></td>
            <td><?= badge_kondisi($c['kondisi']) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($terbaru)): ?><tr><td colspan="5" class="text-center">Belum ada catatan.</td></tr><?php endif; ?>
        </table>
      </div>
    </div>
  </div>
</div>
<?php page_close();
