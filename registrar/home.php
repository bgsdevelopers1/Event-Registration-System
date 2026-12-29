<?php
$search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
$whereParts = array();
$params = array();

if (!is_authenticated_admin()) {
    $whereParts[] = 'user_id = ?';
    $params[] = (int) $_settings->userdata('id');
}
if ($search !== '') {
    $whereParts[] = '(title LIKE ? OR description LIKE ?)';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$sql = 'SELECT * FROM event_list';
if (!empty($whereParts)) {
    $sql .= ' WHERE ' . implode(' AND ', $whereParts);
}
$sql .= ' ORDER BY datetime_start ASC';
$events = $conn->fetchAll($sql, $params);
?>
<div class="h-100 pt-3">
  <form action="" method="get">
    <div class="w-100 d-flex justify-content-center">
      <div class="input-group col-md-5">
        <input type="text" class="form-control" name="search" value="<?= e($search) ?>" placeholder="Search Event">
        <div class="input-group-append">
          <button type="submit" class="btn btn-light border">
            <i class="fas fa-search text-muted"></i>
          </button>
        </div>
      </div>
    </div>
  </form>
  <hr>
  <div class="col-md-12">
    <div class="row row-cols-lg-3 row-cols-sm-2 row-cols-1">
      <?php foreach ($events as $row):
          $startTs = strtotime($row['datetime_start']);
          $endTs = strtotime($row['datetime_end']);
          $nowTs = time();
      ?>
        <a href="./?page=registration&amp;e=<?= e(md5((string) $row['id'])) ?>" class="col mb-3 text-decoration-none">
          <div class="callout callout-info event_item text-dark h-100 mb-0">
            <dl>
              <dt><b><?= e($row['title']) ?></b></dt>
              <dd class="mb-1"><?= e($row['description']) ?></dd>
              <dd class="text-muted small mb-0"><i class="fa fa-map-marker-alt mr-1"></i><?= e($row['venue']) ?></dd>
              <dd class="text-muted small"><i class="fa fa-clock mr-1"></i><?= e(date('M d, Y h:i A', $startTs)) ?></dd>
            </dl>
            <div class="w-100 d-flex justify-content-end">
              <?php if ($startTs > $nowTs): ?>
                <span class="badge badge-secondary">Pending</span>
              <?php elseif ($endTs <= $nowTs): ?>
                <span class="badge badge-success">Done</span>
              <?php else: ?>
                <span class="badge badge-primary">On-Going</span>
              <?php endif; ?>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
      <?php if (empty($events)): ?>
        <div class="col-12 text-center text-muted py-4">No events found.</div>
      <?php endif; ?>
    </div>
  </div>
</div>
