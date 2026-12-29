<?php
require_once dirname(__DIR__) . '/config.php';
require_registrar_html(base_url . 'portal.php');

$pageRaw = isset($_GET['page']) ? trim((string) $_GET['page'], " \t\n\r\0\x0B/") : 'home';
$allowedPages = allowed_registrar_pages();
$page = array_key_exists($pageRaw, $allowedPages) ? $pageRaw : '__404__';
?>
<!DOCTYPE html>
<html lang="en" style="height: auto;">
<?php require_once __DIR__ . '/inc/header.php'; ?>
<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php require_once __DIR__ . '/inc/topBarNav.php'; ?>
    <div class="content-wrapper" style="min-height: 567.854px;">
      <div class="container main-container h-100">
        <?php
        if ($page === '__404__') {
            http_response_code(404);
            include __DIR__ . '/404.html';
        } else {
            include __DIR__ . '/' . $allowedPages[$page];
        }
        ?>
      </div>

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
