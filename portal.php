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
<html lang="en">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<style>
  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
  }
  body.event-login-bg {
    min-height: 100vh;
    width: 100%;
    background-image: linear-gradient(rgba(10, 12, 20, 0.42), rgba(10, 12, 20, 0.52)), url("<?= e(base_url . 'uploads/event-bg.jpg') ?>");
    background-size: cover;
    background-repeat: no-repeat;
    background-position: center center;
    background-attachment: fixed;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px 16px;
  }
  #event-login-wrap {
    width: 100%;
    max-width: 960px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
  }
  #event-logo-img {
    height: 135px;
    width: 135px;
    object-fit: cover;
    object-position: center center;
    border-radius: 50%;
    background: #ffffff;
    padding: 6px;
    border: 4px solid rgba(255, 255, 255, 0.92);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.45);
    margin-bottom: 18px;
  }
  .event-login-title {
    color: #ffffff !important;
    font-size: 3.1rem;
    font-weight: 800;
    line-height: 1.18;
    text-shadow: 0 4px 16px rgba(0, 0, 0, 0.85), 0 2px 4px rgba(0, 0, 0, 0.9);
    margin-bottom: 28px;
    padding: 0 12px;
  }
  .event-login-card {
    width: 100%;
    max-width: 400px;
    border-radius: 8px !important;
    border: 0 !important;
    border-top: 4px solid #007bff !important;
    box-shadow: 0 18px 45px rgba(0, 0, 0, 0.5) !important;
    background: rgba(255, 255, 255, 0.97) !important;
    text-align: left;
  }
  .event-login-card .card-header {
    background: transparent;
    border-bottom: 1px solid #e9ecef;
    padding: 16px 20px;
  }
  .event-login-card .card-header h4 {
    margin: 0;
    font-weight: 700;
    color: #1f2937;
    text-align: center;
  }
  .event-login-card .card-body {
    padding: 22px 24px 20px;
  }
  .event-login-card .form-control {
    height: 44px;
    font-size: 0.95rem;
  }
  .event-login-card .btn-signin {
    height: 40px;
    font-weight: 600;
    letter-spacing: 0.02em;
  }
  @media (max-width: 768px) {
    .event-login-title {
      font-size: 2rem;
    }
    #event-logo-img {
      height: 110px;
      width: 110px;
    }
  }
</style>
<body class="event-login-bg">
  <div id="event-login-wrap">
    <img src="<?= e(validate_image($_settings->info('logo'))) ?>" alt="Event System Logo" id="event-logo-img">
    <h1 class="event-login-title"><?= e($_settings->info('name')) ?></h1>

    <div class="card card-outline card-primary event-login-card">
      <div class="card-header">
        <h4>Registrar Login</h4>
      </div>
      <div class="card-body">
        <div id="msg"></div>
        <form id="r-login" action="" method="post">
          <div class="input-group mb-3">
            <input type="text" class="form-control" name="username" placeholder="Username" autocomplete="username" autofocus required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" name="password" placeholder="Password" autocomplete="current-password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row align-items-center mt-2">
            <div class="col-7">
              <a href="<?= e(base_url . 'admin/') ?>" class="font-weight-medium">Admin Login</a>
            </div>
            <div class="col-5">
              <button type="submit" class="btn btn-primary btn-block btn-flat btn-signin">Sign In</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="<?= e(base_url) ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url) ?>dist/js/adminlte.min.js"></script>
</body>
</html>
