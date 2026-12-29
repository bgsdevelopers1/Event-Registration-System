<?php
require_once dirname(__DIR__) . '/config.php';
if (is_authenticated_admin()) {
    redirect('admin/index.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="ers-auth-body">
  <div class="ers-auth-shell ers-single">
    <div class="ers-auth-panel">
      <div class="text-center mb-3">
        <div class="ers-logo-badge mx-auto mb-3" style="width:68px;height:68px;border:2px solid #e2e8f0;box-shadow:0 8px 20px rgba(79,70,229,0.18);">
          <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="System Logo">
        </div>
        <span class="ers-panel-badge"><i class="fas fa-shield-alt"></i> Admin Console</span>
        <h2 class="ers-panel-title">Admin Sign In</h2>
        <p class="ers-panel-sub mb-3"><?= e($_settings->info('name')) ?></p>
      </div>

      <form id="login-frm" action="" method="post">
        <label class="ers-label" for="a-username">Username</label>
        <div class="ers-input-wrap">
          <i class="fas fa-user ers-input-icon"></i>
          <input type="text" id="a-username" class="ers-input" name="username" placeholder="Enter admin username" autocomplete="username" autofocus required>
        </div>

        <label class="ers-label" for="a-password">Password</label>
        <div class="ers-input-wrap">
          <i class="fas fa-lock ers-input-icon"></i>
          <input type="password" id="a-password" class="ers-input" name="password" placeholder="Enter admin password" autocomplete="current-password" required>
          <button type="button" class="ers-pw-toggle" id="toggle-pw" aria-label="Show password">
            <i class="fas fa-eye"></i>
          </button>
        </div>

        <button type="submit" class="ers-btn-primary">
          <span>Sign In as Admin</span>
          <i class="fas fa-arrow-right"></i>
        </button>
      </form>

      <div class="ers-divider">or</div>

      <a href="<?= e(base_url) ?>" class="ers-btn-secondary">
        <i class="fas fa-qrcode"></i>
        <span>Go to Registrar Portal</span>
      </a>

      <div class="ers-auth-footer">
        &copy; <?= date('Y') ?> <?= e($_settings->info('short_name') ?: 'ERS-QR') ?> &middot; Protected Admin Area
      </div>
    </div>
  </div>

  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url) ?>dist/js/adminlte.min.js"></script>
  <script>
    (function () {
      var btn = document.getElementById('toggle-pw');
      var pw = document.getElementById('a-password');
      if (btn && pw) {
        btn.addEventListener('click', function () {
          var isText = pw.type === 'text';
          pw.type = isText ? 'password' : 'text';
          btn.innerHTML = isText ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
      }
    })();
  </script>
</body>
</html>
