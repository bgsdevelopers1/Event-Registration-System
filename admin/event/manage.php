<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_admin_html(base_url . 'admin/login.php');

$ev = null;
if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $ev = $conn->fetchOne('SELECT * FROM event_list WHERE id = ? LIMIT 1', array((int) $_GET['id']));
}
$id = $ev ? (int) $ev['id'] : '';
$title = $ev ? $ev['title'] : '';
$venue = $ev ? $ev['venue'] : '';
$description = $ev ? $ev['description'] : '';
$datetime_start = $ev ? date('Y-m-d\TH:i', strtotime($ev['datetime_start'])) : '';
$datetime_end = $ev ? date('Y-m-d\TH:i', strtotime($ev['datetime_end'])) : '';
$user_id = $ev ? (int) $ev['user_id'] : 0;
$limit_registration = $ev ? (int) $ev['limit_registration'] : 0;
$limit_time = $ev ? $ev['limit_time'] : '';
?>
<form action="" id="event-frm">
  <div id="msg" class="form-group"></div>
  <input type="hidden" name="id" value="<?= e($id) ?>">
  <div class="form-group">
    <label for="title" class="control-label">Title</label>
    <input type="text" class="form-control form-control-sm" name="title" id="title" value="<?= e($title) ?>" required>
  </div>
  <div class="form-group">
    <label for="venue" class="control-label">Venue</label>
    <input type="text" class="form-control form-control-sm" name="venue" id="venue" value="<?= e($venue) ?>" required>
  </div>
  <div class="form-group">
    <label for="description" class="control-label">Description</label>
    <textarea class="form-control form-control-sm" name="description" id="description" rows="3" required><?= e($description) ?></textarea>
  </div>
  <div class="form-group">
    <label for="datetime_start" class="control-label">DateTime Start</label>
    <input type="datetime-local" class="form-control form-control-sm" name="datetime_start" id="datetime_start" value="<?= e($datetime_start) ?>" required>
  </div>
  <div class="form-group">
    <label for="datetime_end" class="control-label">DateTime End</label>
    <input type="datetime-local" class="form-control form-control-sm" name="datetime_end" id="datetime_end" value="<?= e($datetime_end) ?>" required>
  </div>
  <div class="form-group">
    <label for="user_id" class="control-label">Assign To</label>
    <select name="user_id" id="user_id" class="custom-select select2" required>
      <option value=""></option>
      <?php
      $users = $conn->fetchAll("SELECT id, (firstname || ' ' || lastname) AS name FROM users WHERE type = 2 ORDER BY name ASC");
      foreach ($users as $row):
      ?>
        <option value="<?= (int) $row['id'] ?>" <?= $user_id === (int) $row['id'] ? 'selected' : '' ?>><?= e(ucwords($row['name'])) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <div class="icheck-primary">
      <input type="checkbox" id="limit_registration" name="limit_registration" value="1" <?= $limit_registration === 1 ? 'checked' : '' ?>>
      <label for="limit_registration">Limited Time Of Registration Only</label>
    </div>
  </div>
  <div class="form-group" style="<?= $limit_registration === 1 ? '' : 'display:none' ?>">
    <label for="limit_time" class="control-label">Limit Registration Time (In Minutes)</label>
    <input type="number" min="0" class="form-control form-control-sm" name="limit_time" id="limit_time" value="<?= e($limit_time) ?>">
  </div>
</form>
<script>
  $(document).ready(function () {
    $('.select2').select2();
    $('#limit_registration').on('change input', function () {
      if ($(this).is(':checked')) {
        $('#limit_time').parent().show('slow');
        $('#limit_time').attr('required', true);
      } else {
        $('#limit_time').parent().hide('slow');
        $('#limit_time').attr('required', false);
      }
    });
    $('#event-frm').submit(function (e) {
      e.preventDefault();
      start_loader();
      $('.err_msg').remove();
      $.ajax({
        url: _base_url_ + 'classes/Master.php?f=save_event',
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
          } else if (resp && resp.status === 'duplicate') {
            $('#event-frm #msg').prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> Title already exists.</div>");
            $('#event-frm input#title').addClass('is-invalid').focus();
            end_loader();
          } else {
            alert_toast((resp && resp.msg) ? resp.msg : 'An error occurred.', 'error');
            end_loader();
          }
        }
      });
    });
  });
</script>
