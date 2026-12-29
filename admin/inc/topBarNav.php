<nav class="main-header navbar navbar-expand navbar-white navbar-light text-sm">
  <ul class="navbar-nav">
    <li class="nav-item d-none d-sm-inline-block">
      <a href="<?= e(base_url) ?>" class="nav-link"><?= e(!isMobileDevice() ? $_settings->info('name') : $_settings->info('short_name')) ?></a>
    </li>
  </ul>
  <ul class="navbar-nav ml-auto">
    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?= e(base_url . 'admin/?page=system_info') ?>" role="button" title="System Settings">
        <i class="fas fa-cog"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?= e(base_url . 'classes/Login.php?f=logout') ?>" role="button" title="Logout">
        <i class="fas fa-sign-out-alt"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
  </ul>
</nav>
