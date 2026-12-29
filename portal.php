<?php
require_once __DIR__ . '/config.php';
if (is_authenticated_registrar()) {
    redirect('registrar/index.php');
}
if (is_authenticated_admin()) {
    redirect('admin/index.php');
}

$eventCount = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list', array(), 0);
$guestCount = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_audience', array(), 0);
?>
<!DOCTYPE html>
<html lang="en">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="ers-auth-body">
  <div class="ers-auth-shell">
    <!-- Left Branding Panel -->
    <div class="ers-auth-hero">
      <div>
        <div class="ers-brand-row">
          <div class="ers-logo-badge">
            <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="System Logo">
          </div>
          <div>
            <div class="ers-brand-tag">Smart Check-In Platform</div>
            <div class="ers-brand-short"><?= e($_settings->info('short_name') ?: 'ERS-QR') ?></div>
          </div>
        </div>

        <h1 class="ers-hero-title"><?= e($_settings->info('name')) ?></h1>
        <p class="ers-hero-desc">
          Fast, contactless event check-ins with unique QR passes, real-time attendee tracking, and instant attendance reports.
        </p>

        <div class="ers-feature-list">
          <div class="ers-feature-item">
            <span class="ers-feature-icon"><i class="fas fa-qrcode"></i></span>
            <span>Instant QR Code Scanning &amp; Duplicate Protection</span>
          </div>
          <div class="ers-feature-item">
            <span class="ers-feature-icon"><i class="fas fa-users"></i></span>
            <span>Live Attendee Feed &amp; Guest Pass Printing</span>
          </div>
          <div class="ers-feature-item">
            <span class="ers-feature-icon"><i class="fas fa-chart-bar"></i></span>
            <span>Cloudflare D1 Backed Reports &amp; Role Access</span>
          </div>
        </div>
      </div>

      <div class="ers-hero-stats">
        <div class="ers-stat-box">
          <div class="ers-stat-num"><?= $eventCount ?></div>
          <div class="ers-stat-label">Scheduled Events</div>
        </div>
        <div class="ers-stat-box">
          <div class="ers-stat-num"><?= $guestCount ?></div>
          <div class="ers-stat-label">Registered Guests</div>
        </div>
      </div>
    </div>

    <!-- Right Sign-In Panel -->
    <div class="ers-auth-panel">
      <div>
        <span class="ers-panel-badge"><i class="fas fa-id-badge"></i> Registrar Access</span>
        <h2 class="ers-panel-title">Welcome Back</h2>
        <p class="ers-panel-sub">Sign in to manage event check-ins and scan QR passes.</p>

        <div id="msg"></div>

        <form id="r-login" method="post" action="">
          <label class="ers-label" for="r-username">Username</label>
          <div class="ers-input-wrap">
            <i class="fas fa-user ers-input-icon"></i>
            <input type="text" id="r-username" class="ers-input" name="username" placeholder="Enter your username" autocomplete="username" autofocus required>
          </div>

          <label class="ers-label" for="r-password">Password</label>
          <div class="ers-input-wrap">
            <i class="fas fa-lock ers-input-icon"></i>
            <input type="password" id="r-password" class="ers-input" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button type="button" class="ers-pw-toggle" id="toggle-pw" aria-label="Show password">
              <i class="fas fa-eye"></i>
            </button>
          </div>

          <button type="submit" class="ers-btn-primary">
            <span>Sign In to Registrar Portal</span>
            <i class="fas fa-arrow-right"></i>
          </button>
        </form>

        <div class="ers-divider">or</div>

        <a href="<?= e(base_url . 'admin/') ?>" class="ers-btn-secondary">
          <i class="fas fa-shield-alt"></i>
          <span>Login as Administrator</span>
        </a>

        <div class="ers-auth-footer">
          &copy; <?= date('Y') ?> <?= e($_settings->info('short_name') ?: 'ERS-QR') ?> &middot; Secure QR Attendance
        </div>
      </div>
    </div>
  </div>

  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url) ?>dist/js/adminlte.min.js"></script>
  <script>
    (function () {
      var btn = document.getElementById('toggle-pw');
      var pw = document.getElementById('r-password');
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
