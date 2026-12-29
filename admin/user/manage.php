<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_admin_html(base_url . 'admin/login.php');

$u = null;
if (isset($_GET['id']) && (int) $_GET['id'] > 0) {
    $u = $conn->fetchOne(
        'SELECT id, firstname, lastname, username, avatar, type FROM users WHERE id = ? LIMIT 1',
        array((int) $_GET['id'])
    );
}
$id = $u ? (int) $u['id'] : '';
$firstname = $u ? $u['firstname'] : '';
$lastname = $u ? $u['lastname'] : '';
$username = $u ? $u['username'] : '';
$avatar = $u ? $u['avatar'] : '';
$type = $u ? (int) $u['type'] : 2;
?>
<form action="" id="people-frm">
  <div class="row">
    <div class="col-md-6">
      <div id="msg" class="form-group"></div>
      <input type="hidden" name="id" value="<?= e($id) ?>">
      <div class="form-group">
        <label for="firstname" class="control-label">First Name</label>
        <input type="text" class="form-control form-control-sm" name="firstname" id="firstname" value="<?= e($firstname) ?>" required>
      </div>
      <div class="form-group">
        <label for="lastname" class="control-label">Last Name</label>
        <input type="text" class="form-control form-control-sm" name="lastname" id="lastname" value="<?= e($lastname) ?>" required>
      </div>
      <div class="form-group">
        <label for="username" class="control-label">Username</label>
        <input type="text" class="form-control form-control-sm" name="username" id="username" value="<?= e($username) ?>" required>
      </div>
      <div class="form-group">
        <label for="password" class="control-label">Password</label>
        <input type="password" class="form-control form-control-sm" name="password" id="password" value="" autocomplete="new-password">
        <small class="text-muted"><i><?= $id !== '' ? 'Leave blank to keep current password.' : 'Leave blank to auto-set to first initial + lastname.' ?></i></small>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label for="type" class="control-label">User Type</label>
        <select name="type" id="type" class="custom-select custom-select-sm">
          <option value="2" <?= $type === 2 ? 'selected' : '' ?>>Registrar</option>
          <option value="1" <?= $type === 1 ? 'selected' : '' ?>>Administrator</option>
        </select>
      </div>
      <div class="form-group">
        <label class="control-label">Image</label>
        <div class="custom-file">
          <input type="file" class="custom-file-input" id="customFile" name="img" accept="image/png,image/jpeg" onchange="displayImg(this)">
          <label class="custom-file-label" for="customFile">Choose file</label>
        </div>
      </div>
      <div class="form-group d-flex justify-content-center">
        <img src="<?= e(validate_image($avatar)) ?>" alt="Avatar" id="cimg" class="img-fluid img-thumbnail">
      </div>
      <?php if ($id !== ''): ?>
        <div class="form-group">
          <div class="icheck-primary">
            <input type="checkbox" id="resetP" name="preset">
            <label for="resetP">Check to reset password (first initial + lastname)</label>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</form>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    border-radius: 100%;
  }
</style>
<script>
  function displayImg(input) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
  $(document).ready(function () {
    $('#people-frm').submit(function (e) {
      e.preventDefault();
      start_loader();
      $('.err_msg').remove();
      $.ajax({
        url: _base_url_ + 'classes/Users.php?f=save',
        data: new FormData(this),
        cache: false,
        contentType: false,
        processData: false,
        method: 'POST',
        error: function () {
          alert_toast('An error occurred.', 'error');
          end_loader();
        },
        success: function (resp) {
          var code = String(resp).trim();
          if (code === '1') {
            location.reload();
          } else if (code === '3') {
            $('#people-frm #msg').prepend("<div class='alert alert-danger err_msg'><i class='fa fa-exclamation-triangle'></i> Username already exists.</div>");
            $('#people-frm input#username').addClass('is-invalid').focus();
            end_loader();
          } else {
            alert_toast('An error occurred.', 'error');
            end_loader();
          }
        }
      });
    });
  });
</script>
