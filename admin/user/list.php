<?php if ($_settings->chk_flashdata('success')): ?>
<script>
  alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>
<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <div class="card-tools">
        <a class="btn btn-block btn-sm btn-default btn-flat border-primary new_user" href="javascript:void(0)"><i class="fa fa-plus"></i> Add New</a>
      </div>
    </div>
    <div class="card-body">
      <table class="table table-hover table-bordered" id="list">
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Username</th>
            <th>Type</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $rows = $conn->fetchAll(
              "SELECT id, firstname, lastname, username, avatar, type, (firstname || ' ' || lastname) AS name
               FROM users
               WHERE id != ?
               ORDER BY name ASC",
              array((int) $_settings->userdata('id'))
          );
          foreach ($rows as $row):
          ?>
            <tr>
              <th class="text-center"><?= $i++ ?></th>
              <td class="text-center"><img class="direct-chat-img border" src="<?= e(validate_image($row['avatar'])) ?>" alt="Avatar" style="float:unset;object-fit:cover;"></td>
              <td><b><?= e(ucwords($row['name'])) ?></b></td>
              <td><b><?= e($row['username']) ?></b></td>
              <td><b><?= (int) $row['type'] === 1 ? 'Admin' : 'Registrar' ?></b></td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>" class="btn btn-primary btn-sm btn-flat manage_user">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button type="button" class="btn btn-danger btn-sm btn-flat delete_user" data-id="<?= (int) $row['id'] ?>">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
  $(document).ready(function () {
    $('.new_user').click(function () {
      uni_modal('New User', './user/manage.php', 'mid-large');
    });
    $('.manage_user').click(function () {
      uni_modal('Manage User', './user/manage.php?id=' + encodeURIComponent($(this).attr('data-id')), 'mid-large');
    });
    $('.delete_user').click(function () {
      _conf('Are you sure you want to delete this User?', 'delete_user', [$(this).attr('data-id')]);
    });
    $('#list').dataTable();
  });
  function delete_user($id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Users.php?f=delete',
      method: 'POST',
      data: { id: $id },
      error: function () {
        alert_toast('An error occurred.', 'error');
        end_loader();
      },
      success: function (resp) {
        if (String(resp).trim() === '1') {
          location.reload();
        } else {
          alert_toast('Deleting user failed.', 'error');
          end_loader();
        }
      }
    });
  }
</script>
