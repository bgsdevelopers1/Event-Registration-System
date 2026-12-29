<?php
require_once __DIR__ . '/config.php';
if (is_authenticated_registrar()) {
    redirect('registrar/index.php');
}
if (is_authenticated_admin()) {
    redirect('admin/index.php');
}
?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="hold-transition lockscreen">
  <style>
    .lockscreen-image {
      left: -27px;
      top: -3px;
    }
    .lockscreen-image img {
      object-fit: cover;
    }
  </style>
  <div class="lockscreen-wrapper">
    <div class="lockscreen-logo">
      <a href="<?= e(base_url) ?>"><strong><?= e($_settings->info('name')) ?></strong></a>
    </div>
    <div class="lockscreen-name mb-2 text-muted">Registrar Portal Sign In</div>
    <div class="lockscreen-item">
      <div class="lockscreen-image">
        <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="System Logo">
      </div>
      <form class="lockscreen-credentials" id="r-login" method="post" action="">
        <div class="input-group">
          <input type="text" class="form-control" name="username" placeholder="Username" autocomplete="username" required>
        </div>
        <div class="input-group">
          <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="current-password" required>
          <div class="input-group-append">
            <button type="submit" class="btn" title="Sign In">
              <i class="fas fa-arrow-right text-muted"></i>
            </button>
          </div>
        </div>
      </form>
    </div>
    <div id="msg" class="mt-3"></div>
    <div class="help-block text-center mt-2">
      <a href="<?= e(base_url . 'admin/') ?>">Login as Admin</a>
    </div>
  </div>
  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url) ?>dist/js/adminlte.min.js"></script>
</body>
</html>
