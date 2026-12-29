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
<div class="h-100 pt-4 pb-4">
  <div class="text-center mb-4">
    <h2 class="font-weight-bold text-dark mb-1">Your Assigned Events</h2>
    <p class="text-muted mb-3">Select an event to view live check-ins or open the QR scanner.</p>
    <form action="" method="get" class="d-flex justify-content-center">
      <div class="input-group col-md-6 shadow-sm" style="border-radius:999px;overflow:hidden;">
        <input type="text" class="form-control border-0 pl-4" name="search" value="<?= e($search) ?>" placeholder="Search events by title or description..." style="height:44px;">
        <div class="input-group-append">
          <button type="submit" class="btn btn-primary px-4">
            <i class="fas fa-search"></i>
          </button>
        </div>
      </div>
    </form>
  </div>
  <div class="col-md-12">
    <div class="row row-cols-lg-3 row-cols-sm-2 row-cols-1">
      <?php foreach ($events as $row):
          $startTs = strtotime($row['datetime_start']);
          $endTs = strtotime($row['datetime_end']);
          $nowTs = time();
      ?>
        <div class="col mb-3">
          <a href="./?page=registration&amp;e=<?= e(md5((string) $row['id'])) ?>" class="text-decoration-none d-block h-100">
            <div class="callout callout-info event_item text-dark h-100 mb-0 p-3 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-start mb-2">
                  <h5 class="font-weight-bold text-dark mb-0 pr-2"><?= e($row['title']) ?></h5>
                  <?php if ($startTs > $nowTs): ?>
                    <span class="badge badge-secondary px-2 py-1">Pending</span>
                  <?php elseif ($endTs <= $nowTs): ?>
                    <span class="badge badge-success px-2 py-1">Done</span>
                  <?php else: ?>
                    <span class="badge badge-primary px-2 py-1">On-Going</span>
                  <?php endif; ?>
                </div>
                <p class="text-muted small mb-3"><?= e($row['description']) ?></p>
              </div>
              <div class="border-top pt-2 small text-muted">
                <div><i class="fa fa-map-marker-alt text-primary mr-1"></i> <?= e($row['venue']) ?></div>
                <div class="mt-1"><i class="fa fa-clock text-primary mr-1"></i> <?= e(date('M d, Y h:i A', $startTs)) ?></div>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (empty($events)): ?>
        <div class="col-12 text-center text-muted py-5">
          <i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>
          No events found.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
