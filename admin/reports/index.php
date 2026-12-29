<?php
$events = $conn->fetchAll('SELECT * FROM event_list ORDER BY title ASC');
$eventId = isset($_GET['eid']) ? (int) $_GET['eid'] : 0;
$selectedEvent = null;
foreach ($events as $ev) {
    if ($eventId === 0 || (int) $ev['id'] === $eventId) {
        $selectedEvent = $ev;
        $eventId = (int) $ev['id'];
        break;
    }
}
$regRows = array();
if ($selectedEvent) {
    $regRows = $conn->fetchAll(
        'SELECT a.name, a.contact, a.email, a.remarks, r.id AS rid, r.date_created AS rdate
         FROM registration_history r
         INNER JOIN event_audience a ON a.id = r.audience_id
         WHERE r.event_id = ?
         ORDER BY r.id ASC',
        array($eventId)
    );
}
?>
<div class="col-md-12">
  <div class="card card-outline card-primary">
    <div class="card-body">
      <form action="" id="filter-frm">
        <div class="row align-items-end">
          <div class="col-sm-4">
            <div class="form-group mb-0">
              <label for="event_id">Event</label>
              <select name="event_id" id="event_id" class="custom-select custom-select-sm select2">
                <?php foreach ($events as $row): ?>
                  <option value="<?= (int) $row['id'] ?>" <?= $eventId === (int) $row['id'] ? 'selected' : '' ?>><?= e(ucwords($row['title'])) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-sm-4">
            <button class="btn btn-sm btn-primary" type="submit"><i class="fa fa-filter"></i> Filter</button>
            <button class="btn btn-sm btn-success" type="button" onclick="_Print()"><i class="fa fa-print"></i> Print</button>
          </div>
        </div>
      </form>
      <hr class="border-primary">
      <div id="report-tbl-holder">
        <h4 class="text-center">Attendance Report</h4>
        <hr>
        <?php if (!$selectedEvent): ?>
          <div class="alert alert-info">No events available yet.</div>
        <?php else: ?>
          <div class="callout">
            <div class="row">
              <div class="col-md-6">
                <dl>
                  <dt>Event Title</dt>
                  <dd><?= e($selectedEvent['title']) ?></dd>
                </dl>
                <dl>
                  <dt>Event Venue</dt>
                  <dd><?= e($selectedEvent['venue']) ?></dd>
                </dl>
                <dl>
                  <dt>Event Description</dt>
                  <dd><?= e($selectedEvent['description']) ?></dd>
                </dl>
              </div>
              <div class="col-md-6">
                <dl>
                  <dt>Event Start</dt>
                  <dd><?= e(date('M d, Y h:i A', strtotime($selectedEvent['datetime_start']))) ?></dd>
                </dl>
                <dl>
                  <dt>Event End</dt>
                  <dd><?= e(date('M d, Y h:i A', strtotime($selectedEvent['datetime_end']))) ?></dd>
                </dl>
                <?php if ((int) $selectedEvent['limit_registration'] === 1): ?>
                  <dl>
                    <dt>Registration Cut-off Time</dt>
                    <dd><?= e(date('M d, Y h:i A', strtotime($selectedEvent['datetime_end'] . ' +' . (int) $selectedEvent['limit_time'] . ' minutes'))) ?></dd>
                  </dl>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <table id="report-tbl" class="table table-striped table-bordered">
            <thead>
              <tr>
                <th>#</th>
                <th>Date/Time</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Email</th>
                <th>Remarks</th>
              </tr>
            </thead>
            <tbody>
              <?php $i = 1; foreach ($regRows as $row): ?>
                <tr>
                  <td class="text-center"><?= $i++ ?></td>
                  <td><?= e(date('M d, Y h:i A', strtotime($row['rdate']))) ?></td>
                  <td><?= e(ucwords($row['name'])) ?></td>
                  <td><?= e($row['contact']) ?></td>
                  <td><?= e($row['email']) ?></td>
                  <td><?= e($row['remarks']) ?></td>
                </tr>
              <?php endforeach; ?>
              <?php if (empty($regRows)): ?>
                <tr>
                  <th class="text-center" colspan="6">No Data.</th>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<script>
  function _Print() {
    start_loader();
    var head = $('head').clone();
    var report = $('#report-tbl-holder').clone();
    var nw = window.open('', '_blank', 'height=900,width=1200');
    nw.document.write('<html>' + head.prop('outerHTML') + '<body class="p-3">' + report.html() + '</body></html>');
    nw.document.close();
    setTimeout(function () {
      nw.print();
      setTimeout(function () {
        nw.close();
        end_loader();
      }, 300);
    }, 400);
  }
  $(document).ready(function () {
    $('.select2').select2();
    $('#filter-frm').submit(function (e) {
      e.preventDefault();
      location.replace(_base_url_ + 'admin/?page=reports&eid=' + encodeURIComponent($('#event_id').val()));
    });
  });
</script>
