<?php
$hitung = function ($sql) use ($db) {
    $r = $db->sql($sql);
    return (int)$r[0]['n'];
};

$totalUser    = $hitung("SELECT COUNT(*) AS n FROM users WHERE role='user'");
$totalTanaman = $hitung("SELECT COUNT(*) AS n FROM tanaman");
$totalCatatan = $hitung("SELECT COUNT(*) AS n FROM catatan_perkembangan");
$totalJenis   = $hitung("SELECT COUNT(*) AS n FROM jenis_tanaman");

$userBaru = $db->sql("SELECT nama, email, status, created_at FROM users WHERE role='user' ORDER BY created_at DESC, id_user DESC LIMIT 5");
$perJenis = $db->sql("SELECT j.nama_jenis, COUNT(t.id_tanaman) AS jml
                      FROM jenis_tanaman j LEFT JOIN tanaman t ON t.id_jenis = j.id_jenis
                      GROUP BY j.id_jenis, j.nama_jenis ORDER BY jml DESC, j.nama_jenis LIMIT 8");

page_open('Dashboard Admin', [['Dashboard']]);
?>
<div class="row">
  <?php
  $boxes = [
      ['Total User',      $totalUser,    'bi-people-fill',  'primary'],
      ['Total Tanaman',   $totalTanaman, 'bi-flower2',      'success'],
      ['Total Catatan',   $totalCatatan, 'bi-journal-text', 'info'],
      ['Jenis Tanaman',   $totalJenis,   'bi-tags-fill',    'warning'],
  ];
  foreach ($boxes as $b): ?>
  <div class="col-12 col-sm-6 col-lg-3">
    <div class="info-box">
      <span class="info-box-icon text-bg-<?= $b[3] ?> shadow-sm"><i class="bi <?= $b[2] ?>"></i></span>
      <div class="info-box-content">
        <span class="info-box-text"><?= e($b[0]) ?></span>
        <span class="info-box-number"><?= $b[1] ?></span>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row">
  <div class="col-lg-7">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Pengguna terbaru</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <tr><th>Nama</th><th>Email</th><th>Status</th><th>Terdaftar</th></tr>
          <?php foreach ($userBaru as $u): ?>
          <tr>
            <td><?= e($u['nama']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge text-bg-<?= $u['status'] === 'aktif' ? 'success' : 'secondary' ?>"><?= e(ucfirst($u['status'])) ?></span></td>
            <td><?= tgl_indo($u['created_at']) ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($userBaru)): ?><tr><td colspan="4" class="text-center">Belum ada pengguna.</td></tr><?php endif; ?>
        </table>
      </div>
      <div class="card-footer"><a href="./?page=user">Lihat semua user</a></div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Tanaman per jenis</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped mb-0">
          <tr><th>Jenis</th><th class="text-end">Jumlah</th></tr>
          <?php foreach ($perJenis as $j): ?>
          <tr><td><?= e($j['nama_jenis']) ?></td><td class="text-end"><?= (int)$j['jml'] ?></td></tr>
          <?php endforeach; ?>
        </table>
      </div>
      <div class="card-footer"><a href="./?page=jenis">Kelola jenis tanaman</a></div>
    </div>
  </div>
</div>
<?php page_close();
