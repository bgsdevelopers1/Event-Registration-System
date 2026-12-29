<nav class="main-header navbar navbar-expand-md navbar-light navbar-white top-head">
  <div class="container">
    <a href="<?= e(base_url . 'registrar/') ?>" class="navbar-brand">
      <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8;width: 2.5rem;height: 2.5rem;max-height: unset;object-fit:cover">
      <span class="brand-text font-weight-light"><?= e(!isMobileDevice() ? $_settings->info('name') : $_settings->info('short_name')) ?></span>
    </a>
    <div class="collapse navbar-collapse order-3" id="navbarCollapse">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a href="<?= e(base_url . 'registrar/') ?>" class="nav-link">Home</a>
        </li>
        <?php if (is_authenticated_admin()): ?>
          <li class="nav-item">
            <a href="<?= e(base_url . 'admin/') ?>" class="nav-link">Admin Panel</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>
    <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="<?= e(base_url . 'classes/Login.php?f=rlogout') ?>" role="button" title="Logout">
          <i class="fas fa-sign-out-alt"></i>
        </a>
      </li>
      <li>
        <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
      </li>
    </ul>
  </div>
</nav>
