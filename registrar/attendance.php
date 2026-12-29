<?php
$eventHash = isset($_GET['e']) ? strtolower(trim((string) $_GET['e'])) : '';
?>
<style>
  #qr-reader {
    width: 60%;
  }
  @media (max-width: 720px) {
    #qr-reader {
      width: 100%;
    }
    #qr-reader__scan_region video {
      object-fit: cover !important;
    }
  }
</style>
<script src="<?= e(base_url) ?>dist/js/html5-qrcode.js"></script>
<script src="<?= e(base_url) ?>dist/js/html5-qrcode-scanner.js"></script>
<script src="<?= e(base_url) ?>dist/js/sweetalert.min.js"></script>
<div class="col-md-12 pt-3" id="qr_holder" align="center">
  <div class="w-100 d-flex justify-content-end mb-3">
    <a class="btn btn-primary btn-rounded" id="startLive" href="./?page=registration&amp;e=<?= e($eventHash) ?>"><i class="fa fa-arrow-left mr-1"></i> Back</a>
  </div>
  <div id="qr-reader"></div>
  <div id="qr-reader-results" class="mt-3"></div>
  <div class="col-md-5 mt-3">
    <form id="manual-qr-form" class="input-group">
      <input type="text" class="form-control" id="manual-code" placeholder="Or enter guest QR code hash manually">
      <div class="input-group-append">
        <button class="btn btn-success" type="submit">Check In</button>
      </div>
    </form>
  </div>
</div>
<input type="hidden" id="audience_id" value="">
<script>
  function _qsave() {
    start_loader();
    var audience_id = $('#audience_id').val();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=register',
      method: 'POST',
      data: { audience_id: audience_id, event_id: <?= json_encode($eventHash) ?> },
      dataType: 'json',
      error: function () {
        alert_toast('An error occurred.', 'error');
        end_loader();
      },
      success: function (resp) {
        if (resp && resp.status == 1) {
          swal({
            title: resp.name,
            text: 'Successfully Registered',
            icon: 'success',
            timer: 2000,
            buttons: false
          });
        } else if (resp && resp.status == 2) {
          swal({
            title: 'Code is not Valid',
            text: resp.msg || 'Code is not enrolled in this event',
            icon: 'error',
            timer: 2000,
            buttons: false
          });
        } else if (resp && resp.status == 3) {
          swal({
            title: 'Already Recorded',
            text: resp.name + ' is already recorded',
            icon: 'warning',
            timer: 2000,
            buttons: false
          });
        } else if (resp && resp.status == 4) {
          swal({
            title: 'Registration Closed',
            text: resp.msg || 'Registration cut-off time has passed.',
            icon: 'error',
            timer: 2000,
            buttons: false
          });
        } else {
          alert_toast('An error occurred.', 'error');
        }
        setTimeout(function () {
          $('#audience_id').val('');
          $('#manual-code').val('');
          end_loader();
        }, 2100);
      }
    });
  }

  function docReady(fn) {
    if (document.readyState === 'complete' || document.readyState === 'interactive') {
      setTimeout(fn, 1);
    } else {
      document.addEventListener('DOMContentLoaded', fn);
    }
  }

  docReady(function () {
    function onScanSuccess(qrCodeMessage) {
      if (qrCodeMessage && qrCodeMessage !== $('#audience_id').val()) {
        $('#audience_id').val(qrCodeMessage);
        _qsave();
      }
    }
    var html5QrcodeScanner = new Html5QrcodeScanner('qr-reader', { fps: 5, qrbox: 180 });
    html5QrcodeScanner.render(onScanSuccess);

    $('#manual-qr-form').submit(function (e) {
      e.preventDefault();
      var code = $('#manual-code').val().trim();
      if (!code) return;
      $('#audience_id').val(code);
      _qsave();
    });
  });
</script>
