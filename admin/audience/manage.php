<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_admin_html(base_url . 'admin/login.php');

$aud = null;
if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $aud = $conn->fetchOne('SELECT * FROM event_audience WHERE id = ? LIMIT 1', array((int) $_GET['id']));
}
$id = $aud ? (int) $aud['id'] : '';
$name = $aud ? $aud['name'] : '';
$email = $aud ? $aud['email'] : '';
$contact = $aud ? $aud['contact'] : '';
$remarks = $aud ? $aud['remarks'] : '';
$event_id = $aud ? (int) $aud['event_id'] : 0;
?>
<form action="" id="audience-frm">
  <div id="msg" class="form-group"></div>
  <input type="hidden" name="id" value="<?= e($id) ?>">
  <div class="form-group">
    <label for="name" class="control-label">Fullname</label>
    <input type="text" class="form-control form-control-sm" name="name" id="name" value="<?= e($name) ?>" required>
  </div>
  <div class="form-group">
    <label for="email" class="control-label">Email</label>
    <input type="email" class="form-control form-control-sm" name="email" id="email" value="<?= e($email) ?>" required>
  </div>
  <div class="form-group">
    <label for="contact" class="control-label">Contact</label>
    <input type="text" class="form-control form-control-sm" name="contact" id="contact" value="<?= e($contact) ?>" required>
  </div>
  <div class="form-group">
    <label for="remarks" class="control-label">Remarks</label>
    <textarea class="form-control form-control-sm" name="remarks" id="remarks" required><?= e($remarks) ?></textarea>
  </div>
  <div class="form-group">
    <label for="event_id" class="control-label">Event</label>
    <select name="event_id" id="event_id" class="custom-select select2" required>
      <option value=""></option>
      <?php
      $events = $conn->fetchAll('SELECT id, title FROM event_list ORDER BY title ASC');
      foreach ($events as $row):
      ?>
        <option value="<?= (int) $row['id'] ?>" <?= $event_id === (int) $row['id'] ? 'selected' : '' ?>><?= e(ucwords($row['title'])) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>
<script>
  $(document).ready(function () {
    $('.select2').select2();
    $('#audience-frm').submit(function (e) {
      e.preventDefault();
      start_loader();
      $('.err_msg').remove();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_audience',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        dataType: 'json',
        error: function () {
          alert_toast('An error occurred.', 'error');
          end_loader();
        },
        success: function (resp) {
          if (resp && resp.status === 'success') {
            location.reload();
          } else {
            alert_toast((resp && resp.msg) ? resp.msg : 'An error occurred.', 'error');
            end_loader();
          }
        }
      });
    });
  });
</script>
