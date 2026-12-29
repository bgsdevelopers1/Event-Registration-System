<?php if ($_settings->chk_flashdata('success')): ?>
<script>
  alert_toast(<?= json_encode($_settings->flashdata('success')) ?>, 'success');
</script>
<?php endif; ?>
<div class="col-lg-12">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <div class="card-tools">
        <a class="btn btn-block btn-sm btn-default btn-flat border-primary new_event" href="javascript:void(0)"><i class="fa fa-plus"></i> Add New</a>
      </div>
    </div>
    <div class="card-body">
      <table class="table table-hover table-bordered" id="list">
        <thead>
          <tr>
            <th class="text-center">#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Details</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $i = 1;
          $userRows = $conn->fetchAll("SELECT id, (firstname || ' ' || lastname) AS name FROM users WHERE type IN (1, 2)");
          $assignees = array();
          foreach ($userRows as $urow) {
              $assignees[(int) $urow['id']] = ucwords($urow['name']);
          }
          $rows = $conn->fetchAll('SELECT * FROM event_list ORDER BY title ASC');
          foreach ($rows as $row):
              $assignee = isset($assignees[(int) $row['user_id']]) ? $assignees[(int) $row['user_id']] : 'N/A';
              $startTs = strtotime($row['datetime_start']);
              $endTs = strtotime($row['datetime_end']);
              $nowTs = time();
          ?>
            <tr>
              <th class="text-center"><?= $i++ ?></th>
              <td><b><?= e(ucwords($row['title'])) ?></b></td>
              <td><?= e($row['description']) ?></td>
              <td>
                <small><b>Venue:</b> <?= e($row['venue']) ?></small><br>
                <small><b>DateTime Start:</b> <?= e(date('M d Y h:i A', $startTs)) ?></small><br>
                <small><b>DateTime End:</b> <?= e(date('M d Y h:i A', $endTs)) ?></small><br>
                <small><b>Assigned User:</b> <?= e($assignee) ?></small>
              </td>
              <td class="text-center">
                <?php if ($startTs > $nowTs): ?>
                  <span class="badge badge-secondary">Pending</span>
                <?php elseif ($endTs <= $nowTs): ?>
                  <span class="badge badge-success">Done</span>
                <?php else: ?>
                  <span class="badge badge-primary">On-Going</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <div class="btn-group">
                  <a href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>" class="btn btn-primary btn-sm btn-flat manage_event">
                    <i class="fas fa-edit"></i>
                  </a>
                  <button type="button" class="btn btn-danger btn-sm btn-flat delete_event" data-id="<?= (int) $row['id'] ?>">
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
    $('.new_event').click(function () {
      uni_modal('New Event', './event/manage.php');
    });
    $('.manage_event').click(function () {
      uni_modal('Manage Event', './event/manage.php?id=' + encodeURIComponent($(this).attr('data-id')));
    });
    $('.delete_event').click(function () {
      _conf('Are you sure you want to delete this Event?', 'delete_event', [$(this).attr('data-id')]);
    });
    $('#list').dataTable();
  });
  function delete_event($id) {
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Master.php?f=delete_event',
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
          alert_toast((resp && resp.msg) ? resp.msg : 'Deleting event failed.', 'error');
          end_loader();
        }
      }
    });
  }
</script>
