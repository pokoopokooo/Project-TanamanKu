<?php
$uid = (int)$me['id_user'];
$id  = (int)qs('id');

$r = $id > 0 ? $db->sql("SELECT t.*, j.nama_jenis FROM tanaman t
                         JOIN jenis_tanaman j ON j.id_jenis = t.id_jenis
                         WHERE t.id_tanaman = $id AND t.id_user = $uid") : [];
if (empty($r)) {
    flash('danger', 'Data tanaman tidak ditemukan.');
    redirect('./?page=tanaman');
}
$t = $r[0];

$asc = $db->sql("SELECT * FROM catatan_perkembangan WHERE id_tanaman = $id
                 ORDER BY tanggal_catat ASC, id_catatan ASC");

$prev = null;
foreach ($asc as $i => $c) {
    $asc[$i]['delta'] = $prev === null ? null : (float)$c['tinggi_cm'] - $prev;
    $prev = (float)$c['tinggi_cm'];
}
$desc  = array_reverse($asc);
$awal  = $asc ? $asc[0] : null;
$akhir = $asc ? $asc[count($asc) - 1] : null;

page_open('Riwayat: ' . $t['nama_tanaman'], [['Tanaman Saya', './?page=tanaman'], ['Riwayat']]);
?>
<div class="row">
  <div class="col-lg-4">
    <div class="card mb-3">
      <?php if (!empty($t['foto'])): ?>
        <img src="../uploads/tanaman/<?= e($t['foto']) ?>" class="card-img-top" style="max-height:260px;object-fit:cover" alt="Foto <?= e($t['nama_tanaman']) ?>">
      <?php endif; ?>
      <div class="card-body">
        <h5 class="mb-2"><?= e($t['nama_tanaman']) ?></h5>
        <p class="mb-1"><?= e($t['nama_jenis']) ?> · <?= badge_lokasi($t['lokasi']) ?></p>
        <p class="mb-1 text-body-secondary">Ditanam <?= tgl_indo($t['tanggal_tanam']) ?> (<?= max(0, umur_hari($t['tanggal_tanam'])) ?> hari)</p>
        <?php if (!empty($t['keterangan'])): ?><p class="mt-2 mb-0"><?= nl2br(e($t['keterangan'])) ?></p><?php endif; ?>
      </div>
      <div class="card-footer d-flex gap-2 flex-wrap">
        <a href="./?page=tambah-catatan&tanaman=<?= $id ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah catatan</a>
        <a href="./?page=tambah-tanaman&id=<?= $id ?>" class="btn btn-warning btn-sm">Edit tanaman</a>
      </div>
    </div>

    <?php if ($akhir): ?>
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Ringkasan</h3></div>
      <ul class="list-group list-group-flush">
        <li class="list-group-item d-flex justify-content-between"><span>Jumlah catatan</span><b><?= count($asc) ?></b></li>
        <li class="list-group-item d-flex justify-content-between"><span>Tinggi</span><b><?= angka($awal['tinggi_cm']) ?> → <?= angka($akhir['tinggi_cm']) ?> cm</b></li>
        <li class="list-group-item d-flex justify-content-between"><span>Pertambahan tinggi</span><b><?= ((float)$akhir['tinggi_cm'] - (float)$awal['tinggi_cm'] >= 0 ? '+' : '') . angka((float)$akhir['tinggi_cm'] - (float)$awal['tinggi_cm']) ?> cm</b></li>
        <li class="list-group-item d-flex justify-content-between"><span>Jumlah daun</span><b><?= (int)$awal['jumlah_daun'] ?> → <?= (int)$akhir['jumlah_daun'] ?></b></li>
        <li class="list-group-item d-flex justify-content-between"><span>Kondisi terakhir</span><?= badge_kondisi($akhir['kondisi']) ?></li>
      </ul>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header"><h3 class="card-title">Grafik pertumbuhan</h3></div>
      <div class="card-body">
        <?php if (empty($asc)): ?>
          <p class="text-center text-body-secondary my-4">Belum ada catatan. Tambahkan catatan pertama untuk melihat grafik.</p>
        <?php else: ?>
          <div style="position:relative;height:320px"><canvas id="grafik"></canvas></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="card mb-3">
  <div class="card-header"><h3 class="card-title">Riwayat catatan</h3></div>
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <tr><th>Tanggal</th><th>Tinggi</th><th>Pertumbuhan</th><th>Daun</th><th>Kondisi</th><th>Catatan</th><th>Foto</th><th style="min-width:140px">Opsi</th></tr>
        <?php foreach ($desc as $c): ?>
        <tr>
          <td class="text-nowrap"><?= tgl_indo($c['tanggal_catat']) ?></td>
          <td class="text-nowrap"><?= angka($c['tinggi_cm']) ?> cm</td>
          <td>
            <?php if ($c['delta'] === null): ?><span class="text-body-secondary">-</span>
            <?php else: ?><span class="<?= $c['delta'] >= 0 ? 'text-success' : 'text-danger' ?>"><?= ($c['delta'] >= 0 ? '+' : '') . angka($c['delta']) ?> cm</span><?php endif; ?>
          </td>
          <td><?= (int)$c['jumlah_daun'] ?></td>
          <td><?= badge_kondisi($c['kondisi']) ?></td>
          <td><?= e($c['catatan']) ?></td>
          <td>
            <?php if (!empty($c['foto'])): ?>
              <a href="../uploads/catatan/<?= e($c['foto']) ?>" target="_blank"><img src="../uploads/catatan/<?= e($c['foto']) ?>" width="50" height="50" class="rounded" style="object-fit:cover" alt="Foto catatan"></a>
            <?php endif; ?>
          </td>
          <td>
            <a href="./?page=tambah-catatan&tanaman=<?= $id ?>&id=<?= (int)$c['id_catatan'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <?= btn_hapus('hapus-catatan', ['id' => $c['id_catatan'], 'tanaman' => $id]) ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (empty($desc)): ?><tr><td colspan="8" class="text-center">Belum ada catatan perkembangan.</td></tr><?php endif; ?>
      </table>
    </div>
  </div>
</div>
<?php
page_close();

if (!empty($asc)) {
    $labels = $tinggi = $daun = [];
    foreach ($asc as $c) {
        $labels[] = tgl_indo($c['tanggal_catat']);
        $tinggi[] = (float)$c['tinggi_cm'];
        $daun[]   = (int)$c['jumlah_daun'];
    }
    $flag = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
    $extra_js = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
  var labels = ' . json_encode($labels, $flag) . ';
  var tinggi = ' . json_encode($tinggi, $flag) . ';
  var daun   = ' . json_encode($daun, $flag) . ';
  var txt    = getComputedStyle(document.body).color;
  var grid   = "rgba(128,128,128,0.2)";
  Chart.defaults.color = txt;
  new Chart(document.getElementById("grafik"), {
    type: "line",
    data: {
      labels: labels,
      datasets: [
        { label: "Tinggi (cm)", data: tinggi, borderColor: "#198754", backgroundColor: "#198754", tension: 0.25, yAxisID: "y" },
        { label: "Jumlah daun", data: daun, borderColor: "#0d6efd", backgroundColor: "#0d6efd", tension: 0.25, yAxisID: "y1" }
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: false, interaction: { mode: "index", intersect: false },
      scales: {
        y:  { type: "linear", position: "left",  beginAtZero: true, title: { display: true, text: "Tinggi (cm)" }, grid: { color: grid } },
        y1: { type: "linear", position: "right", beginAtZero: true, title: { display: true, text: "Jumlah daun" }, grid: { drawOnChartArea: false }, ticks: { precision: 0 } },
        x:  { grid: { color: grid } }
      }
    }
  });
})();
</script>';
}
