<?php
$q = qs('q');

$sql = "SELECT j.*, (SELECT COUNT(*) FROM tanaman t WHERE t.id_jenis = j.id_jenis) AS jml
        FROM jenis_tanaman j";
if ($q !== '') {
    $sql .= " WHERE j.nama_jenis LIKE '%" . esc($q) . "%'";
}
$sql .= " ORDER BY j.nama_jenis";
$data = $db->sql($sql);

page_open('Jenis Tanaman', [['Jenis Tanaman']]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Data Jenis Tanaman</h3></div>
  <div class="card-body">
    <div class="d-flex flex-wrap gap-2 mb-3">
      <a href="./?page=tambah-jenis" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
      <form method="get" action="./" class="d-flex gap-2 ms-auto">
        <input type="hidden" name="page" value="jenis">
        <input type="text" name="q" class="form-control" style="width:200px" placeholder="cari nama jenis" value="<?= e($q) ?>">
        <button type="submit" class="btn btn-outline-secondary">Cari</button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <tr><th style="width:50px">No</th><th>Nama jenis</th><th>Deskripsi</th><th class="text-center">Dipakai</th><th style="width:170px">Opsi</th></tr>
        <?php $n = 0; foreach ($data as $d): $n++; ?>
        <tr>
          <td><?= $n ?></td>
          <td><?= e($d['nama_jenis']) ?></td>
          <td><?= e($d['deskripsi']) ?></td>
          <td class="text-center"><?= (int)$d['jml'] ?> tanaman</td>
          <td>
            <a href="./?page=tambah-jenis&id=<?= (int)$d['id_jenis'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <?= btn_hapus('hapus-jenis', ['id' => $d['id_jenis']]) ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if ($n === 0): ?>
        <tr><td colspan="5" class="text-center">
          <?= $q !== '' ? 'Tidak ada data sesuai kata kunci <b class="text-danger">' . e($q) . '</b>' : 'Belum ada jenis tanaman.' ?>
        </td></tr>
        <?php else: ?>
        <tr><td colspan="5" class="text-center">Ditampilkan <?= $n ?> data.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>
<?php page_close();
