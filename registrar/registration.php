<?php
$eventHash = isset($_GET['e']) ? strtolower(trim((string) $_GET['e'])) : '';
$event = null;
if ($eventHash !== '') {
    $allEvents = $conn->fetchAll('SELECT * FROM event_list');
    foreach ($allEvents as $ev) {
        if (md5((string) $ev['id']) === $eventHash) {
            $event = $ev;
            break;
        }
    }
}
if ($event && !is_authenticated_admin() && (int) $event['user_id'] !== (int) $_settings->userdata('id')) {
    $event = null;
}
?>
<style>
  .atooltip, .atooltip:focus {
    background: unset;
    border: unset;
    padding: unset;
  }
</style>
<br>
<?php if (!$event): ?>
  <div class="alert alert-warning">Event not found or you are not assigned to this event. <a href="./">Go back</a>.</div>
<?php else: ?>
<div class="card card-outline card-primary">
  <div class="w-100 d-flex justify-content-center mt-3">
    <a class="btn btn-primary btn-rounded" id="startLive" href="./?page=attendance&amp;e=<?= e($eventHash) ?>"><i class="fa fa-qrcode mr-1"></i> Scan QR</a>
  </div>
  <div class="col-md-12 p-3">
    <div class="callout">
      <div class="row">
        <div class="col-md-6">
          <dl>
            <dt>Event Title</dt>
            <dd><?= e($event['title']) ?></dd>
          </dl>
          <dl>
            <dt>Event Venue</dt>
            <dd><?= e($event['venue']) ?></dd>
          </dl>
          <dl>
            <dt>Event Description</dt>
            <dd><?= e($event['description']) ?></dd>
          </dl>
        </div>
        <div class="col-md-6">
          <dl>
            <dt>Event Start</dt>
            <dd><?= e(date('M d, Y h:i A', strtotime($event['datetime_start']))) ?></dd>
          </dl>
          <dl>
            <dt>Event End</dt>
            <dd><?= e(date('M d, Y h:i A', strtotime($event['datetime_end']))) ?></dd>
          </dl>
          <?php if ((int) $event['limit_registration'] === 1): ?>
            <dl>
              <dt>Registration Cut-off Time</dt>
              <dd><?= e(date('M d, Y h:i A', strtotime($event['datetime_end'] . ' +' . (int) $event['limit_time'] . ' minutes'))) ?></dd>
            </dl>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="d-flex w-100 justify-content-between align-items-center">
      <h3>Present Attendees</h3>
      <div class="input-group input-group-sm mb-3 col-md-4">
        <input type="text" class="form-control" name="search" placeholder="Search attendee...">
      </div>
    </div>
    <hr>
    <div class="row row-cols-lg-4 row-cols-sm-2 row-cols-1" id="present"></div>
    <h5 class="text-center" id="loadData">Loading Data. Please Wait...</h5>
    <h5 class="text-center" id="noData" style="display:none">No Attendees registered yet.</h5>
  </div>
</div>
<div class="d-none" id="clone-item">
  <div class="col a-item">
    <div class="callout border-0">
      <button type="button" class="float-right atooltip" data-toggle="tooltip" data-html="true" title="">
        <i class="fa fa-info-circle text-info"></i>
      </button>
      <dl>
        <dt class="aname"></dt>
        <dd class="aremarks"></dd>
      </dl>
      <div class="w-100 d-flex justify-content-end">
        <small class="text-muted adate"></small>
      </div>
    </div>
  </div>
</div>
<script>
  var Int_func;
  function escHtml(str) {
    return $('<div>').text(str == null ? '' : String(str)).html();
  }
  function fetchRegistrations() {
    var last_id = 0;
    if ($('#present .a-item').length > 0) {
      last_id = $('#present .a-item').last().attr('data-id');
    }
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=load_registration',
      method: 'POST',
      data: { last_id: last_id, event_id: <?= (int) $event['id'] ?> },
      dataType: 'json',
      error: function () {
        alert_toast('An error occurred while loading attendees.', 'error');
        clearInterval(Int_func);
      },
      success: function (resp) {
        $('#loadData').remove();
        if (Array.isArray(resp) && resp.length > 0) {
          resp.forEach(function (item) {
            var _clone = $('#clone-item').clone();
            _clone.find('.aname').text(item.name);
            _clone.find('.aremarks').text(item.remarks);
            _clone.find('.adate').text(item.rdate);
            _clone.find('.atooltip').attr('title', '<b>Contact #:</b> ' + escHtml(item.contact) + ' <br> <b>Email:</b> ' + escHtml(item.email));
            _clone.find('.a-item').attr('data-id', item.rid);
            $('#present').append(_clone.html());
          });
        }
      },
      complete: function () {
        $('[data-toggle="tooltip"]').tooltip();
        if ($('#present .a-item').length > 0) {
          $('#noData').hide();
        } else {
          $('#noData').show();
        }
      }
    });
  }
  $(document).ready(function () {
    $('[data-toggle="tooltip"]').tooltip();
    fetchRegistrations();
    Int_func = setInterval(fetchRegistrations, 4000);
    $('[name=search]').on('input', function () {
      var _filter = $(this).val().toLowerCase();
      $('#present .a-item').each(function () {
        $(this).toggle($(this).text().toLowerCase().includes(_filter));
      });
    });
  });
</script>
<?php endif; ?>
