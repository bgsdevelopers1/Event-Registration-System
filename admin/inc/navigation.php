<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="<?= e(base_url) ?>admin/" class="brand-link text-sm">
    <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8;width: 2.5rem;height: 2.5rem;max-height: unset;object-fit:cover">
    <span class="brand-text font-weight-light"><?= e($_settings->info('short_name')) ?></span>
  </a>
  <div class="sidebar">
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?= e(validate_image($_settings->userdata('avatar'))) ?>" class="img-circle elevation-2" alt="User Image" style="height: 2rem;width: 2rem;object-fit: cover">
      </div>
      <div class="info">
        <a href="<?= e(base_url) ?>admin/?page=user" class="d-block"><?= e(ucwords(trim($_settings->userdata('firstname') . ' ' . $_settings->userdata('lastname')))) ?></a>
      </div>
    </div>
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
        <li class="nav-item">
          <a href="./" class="nav-link nav-home">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-header">Master List</li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>admin/?page=event" class="nav-link nav-event">
            <i class="nav-icon fas fa-th-list"></i>
            <p>Event List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>admin/?page=audience" class="nav-link nav-audience">
            <i class="nav-icon fas fa-users"></i>
            <p>Audience List</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>admin/?page=user/list" class="nav-link nav-user_list">
            <i class="nav-icon fas fa-user-friends"></i>
            <p>User List</p>
          </a>
        </li>
        <li class="nav-header">Report List</li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>admin/?page=reports" class="nav-link nav-reports">
            <i class="nav-icon fas fa-layer-group"></i>
            <p>Report</p>
          </a>
        </li>
        <li class="nav-header">Registrar</li>
        <li class="nav-item">
          <a href="<?= e(base_url) ?>registrar/" class="nav-link">
            <i class="nav-icon fas fa-qrcode"></i>
            <p>QR Scanner Portal</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
<script>
  $(document).ready(function () {
    var activePage = <?= json_encode(isset($page) ? $page : 'home') ?>;
    activePage = String(activePage).replace(/\//gi, '_');
    var $link = $('.nav-link.nav-' + activePage);
    if ($link.length > 0) {
      $link.addClass('active');
    }
  });
</script>
