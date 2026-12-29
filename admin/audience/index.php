<?php if ($_settings->chk_flashdata('success')): ?>
<script>
  alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>
<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <div class="card-tools">
        <a class="btn btn-block btn-sm btn-default btn-flat border-primary new_audience" href="javascript:void(0)"><i class="fa fa-plus"></i> Add New</a>
      </div>
    </div>
    <div class="card-body">
      <table class="table table-hover table-bordered" id="list">
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th>Event</th>
            <th>Name</th>
            <th>Details</th>
            <th>Remarks</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $rows = $conn->fetchAll(
              'SELECT a.*, e.title
               FROM event_audience a
               INNER JOIN event_list e ON e.id = a.event_id
               ORDER BY a.name ASC'
          );
          foreach ($rows as $row):
          ?>
            <tr>
              <th class="text-center"><?= $i++ ?></th>
              <td><b><?= e(ucwords($row['title'])) ?></b></td>
              <td>
                <b><?= e(ucwords($row['name'])) ?></b>
                <span class="ml-1"><a href="javascript:void(0)" class="view_data" data-id="<?= (int) $row['id'] ?>" title="View QR Code"><span class="fa fa-qrcode"></span></a></span>
              </td>
              <td>
                <small><b>Email:</b> <?= e($row['email']) ?></small><br>
                <small><b>Contact #:</b> <?= e($row['contact']) ?></small>
              </td>
              <td><b><?= e($row['remarks']) ?></b></td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>" class="btn btn-primary btn-sm btn-flat manage_audience">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button type="button" class="btn btn-danger btn-sm btn-flat delete_audience" data-id="<?= (int) $row['id'] ?>">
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
    $('.new_audience').click(function () {
      uni_modal('New Audience', './audience/manage.php');
    });
    $('.manage_audience').click(function () {
      uni_modal('Manage Audience', './audience/manage.php?id=' + encodeURIComponent($(this).attr('data-id')));
    });
    $('.view_data').click(function () {
      uni_modal('QR Code Pass', './audience/view.php?id=' + encodeURIComponent($(this).attr('data-id')));
    });
    $('.delete_audience').click(function () {
      _conf('Are you sure you want to delete this audience member?', 'delete_audience', [$(this).attr('data-id')]);
    });
    $('#list').dataTable();
  });
  function delete_audience($id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_audience',
      method: 'POST',
      data: { id: $id },
      dataType: 'json',
      error: function () {
        alert_toast('An error occurred.', 'error');
        end_loader();
      },
      success: function (resp) {
        if (resp && resp.status === 'success') {
          location.reload();
        } else {
          alert_toast((resp && resp.msg) ? resp.msg : 'Deleting guest failed.', 'error');
          end_loader();
        }
      }
    });
  }
</script>
