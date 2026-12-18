<?php
$bodyClass = 'layout-fixed sidebar-expand-lg bg-body-tertiary';
require __DIR__ . '/head.php';

$pageNow = qs('page');
$avatar  = !empty($me['foto_profil'])
    ? '<img src="' . e($base) . 'uploads/profil/' . e($me['foto_profil']) . '" class="user-image rounded-circle shadow" alt="Foto profil" style="object-fit:cover">'
    : '<i class="bi bi-person-circle fs-5 me-1"></i>';
?>
    <div class="app-wrapper">
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup sidebar">
                <i class="bi bi-list"></i>
              </a>
            </li>
          </ul>
          <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
              <a class="nav-link" href="#" id="bd-theme" aria-label="Ganti tema" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
                <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
                <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="bd-theme" style="--bs-dropdown-min-width: 8rem">
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
                    <i class="bi bi-sun-fill me-2"></i> Terang <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
                    <i class="bi bi-moon-fill me-2"></i> Gelap <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
                <li>
                  <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
                    <i class="bi bi-circle-half me-2"></i> Otomatis <i class="bi bi-check-lg ms-auto d-none"></i>
                  </button>
                </li>
              </ul>
            </li>
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <?= $avatar ?>
                <span class="d-none d-md-inline"><?= e($me['nama']) ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li class="px-3 py-2">
                  <div class="fw-semibold"><?= e($me['nama']) ?></div>
                  <small class="text-body-secondary"><?= e($me['email']) ?> · <?= e(ucfirst($me['role'])) ?></small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="./?page=profil"><i class="bi bi-person me-2"></i>Profil</a></li>
                <li><a class="dropdown-item text-danger" href="../logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>

      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./" class="brand-link">
            <img src="<?= e($base) ?>assets/img/logo.png" alt="" width="32" height="32" class="brand-image rounded-2"><span class="brand-text fw-light"><?= e(APP_NAME) ?></span>
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <?php foreach ($menu as $m):
                  $aktif = ($pageNow === $m['page'] || in_array($pageNow, $m['match'] ?? [], true)
                      || ($m['page'] === '' && $pageNow === ''));
              ?>
              <li class="nav-item">
                <a href="./<?= $m['page'] === '' ? '' : '?page=' . e($m['page']) ?>" class="nav-link<?= $aktif ? ' active' : '' ?>">
                  <i class="nav-icon bi <?= e($m['icon']) ?>"></i>
                  <p><?= e($m['label']) ?></p>
                </a>
              </li>
              <?php endforeach; ?>
            </ul>
            <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
              <label style="color: white">Ver 1.0</label>
            </div>
          </nav>
        </div>
      </aside>
