<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_admin_html(base_url . 'admin/login.php');

$aud = null;
if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $aud = $conn->fetchOne(
        'SELECT a.*, e.title FROM event_audience a INNER JOIN event_list e ON e.id = a.event_id WHERE a.id = ? LIMIT 1',
        array((int) $_GET['id'])
    );
}
?>
<?php if (!$aud): ?>
  <div class="alert alert-warning mb-0">Guest record not found.</div>
<?php else:
    $qrHash = md5((string) $aud['id']);
    $qrFile = 'temp/' . $qrHash . '.png';
    if (!is_file(base_app . $qrFile) && function_exists('imagecreate')) {
        require_once base_app . 'libs/phpqrcode/qrlib.php';
        @mkdir(base_app . 'temp', 0775, true);
        @QRcode::png($qrHash, base_app . $qrFile, QR_ECLEVEL_L, 5);
    }
?>
<div class="row">
  <div class="col-md-12 mb-2">
    <button class="btn btn-sm btn-success float-right" type="button" id="print-card"><i class="fa fa-print"></i> Print</button>
  </div>
</div>
<div class="col-md-12" id="event_qr">
  <div class="form-group d-flex justify-content-center">
    <img src="<?= e(validate_image($qrFile)) ?>" alt="QR Code" id="cimg" class="img-fluid img-thumbnail">
  </div>
  <hr class="border-primary">
  <dl>
    <dt>Event</dt>
    <dd><?= e(ucwords($aud['title'])) ?></dd>
  </dl>
  <dl>
    <dt>Name</dt>
    <dd><?= e(ucwords($aud['name'])) ?></dd>
  </dl>
  <dl>
    <dt>Code</dt>
    <dd><code><?= e($qrHash) ?></code></dd>
  </dl>
</div>
<script>
  $('#print-card').click(function () {
    var ccts = $('#event_qr').clone();
    var nw = window.open('', '_blank', 'height=600,width=800');
    nw.document.write(ccts.html());
    nw.document.close();
    nw.print();
    setTimeout(function () {
      nw.close();
    }, 750);
  });
  $(document).ready(function () {
    if ($('#uni_modal .modal-header button.close').length <= 0) {
      $('#uni_modal .modal-header').append('<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>');
    }
  });
</script>
<?php endif; ?>
<style>
  #uni_modal .modal-footer {
    display: none;
  }
  img#cimg {
    height: 160px;
    width: 160px;
    object-fit: contain;
  }
</style>
