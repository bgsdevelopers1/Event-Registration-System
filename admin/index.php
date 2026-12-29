<?php
require_once dirname(__DIR__) . '/config.php';
require_admin_html(base_url . 'admin/login.php');

$pageRaw = isset($_GET['page']) ? trim((string) $_GET['page'], " \t\n\r\0\x0B/") : 'home';
$allowedPages = allowed_admin_pages();
$page = array_key_exists($pageRaw, $allowedPages) ? $pageRaw : '__404__';
$pageTitle = $page === '__404__' ? 'Page Not Found' : ucwords(str_replace(array('_', '/'), ' ', $page));
?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="layout-fixed layout-footer-fixed text-sm sidebar-mini control-sidebar-slide-open layout-navbar-fixed" style="height: auto;">
  <div class="wrapper">
    <?php require_once __DIR__ . '/inc/topBarNav.php'; ?>
    <?php require_once __DIR__ . '/inc/navigation.php'; ?>
    <div class="content-wrapper" style="min-height: 567.854px;">
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0"><?= e($pageTitle) ?></h1>
            </div>
          </div>
        </div>
      </div>
      <section class="content">
        <div class="container-fluid">
          <?php
          if ($page === '__404__') {
              http_response_code(404);
              include __DIR__ . '/404.html';
          } else {
              include __DIR__ . '/' . $allowedPages[$page];
          }
          ?>
        </div>
      </section>

      <div class="modal fade" id="confirm_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Confirmation</h5>
            </div>
            <div class="modal-body">
              <div id="delete_content"></div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="confirm" onclick="">Continue</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="uni_modal" role="dialog">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"></h5>
            </div>
            <div class="modal-body"></div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" id="submit" onclick="$('#uni_modal form').submit()">Save</button>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="uni_modal_right" role="dialog">
        <div class="modal-dialog modal-full-height modal-md" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"></h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span class="fa fa-arrow-right"></span>
              </button>
            </div>
            <div class="modal-body"></div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="viewer_modal" role="dialog">
        <div class="modal-dialog modal-md" role="document">
          <div class="modal-content">
            <button type="button" class="btn-close" data-dismiss="modal"><span class="fa fa-times"></span></button>
            <img src="" alt="">
          </div>
        </div>
      </div>
    </div>
    <?php require_once __DIR__ . '/inc/footer.php'; ?>
</body>
</html>
