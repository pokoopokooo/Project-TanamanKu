<?php
$q = qs('q');

$sql = "SELECT u.*, (SELECT COUNT(*) FROM tanaman t WHERE t.id_user = u.id_user) AS jml_tanaman FROM users u";
if ($q !== '') {
    $k = esc($q);
    $sql .= " WHERE u.nama LIKE '%$k%' OR u.email LIKE '%$k%'";
}
$sql .= " ORDER BY u.role, u.nama";
$data = $db->sql($sql);

page_open('Data User', [['Data User']]);
?>
<div class="card">
  <div class="card-header"><h3 class="card-title">Data Pengguna</h3></div>
  <div class="card-body">
    <form method="get" action="./" class="d-flex gap-2 mb-3 justify-content-end">
      <input type="hidden" name="page" value="user">
      <input type="text" name="q" class="form-control" style="width:240px" placeholder="cari nama / email" value="<?= e($q) ?>">
      <button type="submit" class="btn btn-outline-secondary">Cari</button>
    </form>

    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle">
        <tr><th style="width:50px">No</th><th>Nama</th><th>Email</th><th>Role</th><th class="text-center">Tanaman</th><th>Status</th><th>Terdaftar</th><th>Opsi</th></tr>
        <?php $n = 0; foreach ($data as $d): $n++; ?>
        <tr>
          <td><?= $n ?></td>
          <td><?= e($d['nama']) ?></td>
          <td><?= e($d['email']) ?></td>
          <td><?= e(ucfirst($d['role'])) ?></td>
          <td class="text-center"><?= (int)$d['jml_tanaman'] ?></td>
          <td><span class="badge text-bg-<?= $d['status'] === 'aktif' ? 'success' : 'secondary' ?>"><?= e(ucfirst($d['status'])) ?></span></td>
          <td><?= tgl_indo($d['created_at']) ?></td>
          <td>
            <?php if ($d['role'] === 'admin'): ?>
              <span class="text-body-secondary">-</span>
            <?php else: ?>
              <form method="post" action="./?page=status-user" class="d-inline"
                    onsubmit="return confirm(<?= e(json_encode($d['status'] === 'aktif' ? 'Nonaktifkan akun ini? User tidak bisa masuk lagi.' : 'Aktifkan kembali akun ini?')) ?>)">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$d['id_user'] ?>">
                <button type="submit" class="btn btn-sm btn-<?= $d['status'] === 'aktif' ? 'danger' : 'success' ?>">
                  <?= $d['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                </button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if ($n === 0): ?>
        <tr><td colspan="8" class="text-center">Tidak ada data<?= $q !== '' ? ' sesuai kata kunci <b class="text-danger">' . e($q) . '</b>' : '' ?>.</td></tr>
        <?php else: ?>
        <tr><td colspan="8" class="text-center">Ditampilkan <?= $n ?> data.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>
<?php page_close();
