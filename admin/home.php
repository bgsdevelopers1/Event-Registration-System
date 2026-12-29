<?php
$nowSql = date('Y-m-d H:i:s');
$totalEvents = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list', array(), 0);
$totalAudience = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_audience', array(), 0);
$finishedEvents = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE datetime_end <= ?', array($nowSql), 0);
$ongoingEvents = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE ? BETWEEN datetime_start AND datetime_end', array($nowSql), 0);
?>
<div class="mb-3">
  <h3 class="font-weight-bold text-dark mb-1"><?= e($_settings->info('name')) ?></h3>
  <p class="text-muted mb-0">Overview of scheduled events, registered guests, and live attendance status.</p>
</div>
<section class="content">
  <div class="row">
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box ers-kpi-card p-2">
        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-calendar-alt"></i></span>
        <div class="info-box-content">
          <span class="info-box-text text-muted">Events</span>
          <span class="info-box-number h4 mb-0"><?= $totalEvents ?></span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box ers-kpi-card p-2 mb-3">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
        <div class="info-box-content">
          <span class="info-box-text text-muted">Listed Audience</span>
          <span class="info-box-number h4 mb-0"><?= $totalAudience ?></span>
        </div>
      </div>
    </div>
    <div class="clearfix hidden-md-up"></div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box ers-kpi-card p-2 mb-3">
        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
        <div class="info-box-content">
          <span class="info-box-text text-muted">Finished Events</span>
          <span class="info-box-number h4 mb-0"><?= $finishedEvents ?></span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box ers-kpi-card p-2 mb-3">
        <span class="info-box-icon bg-warning elevation-1 text-white"><i class="fas fa-clock"></i></span>
        <div class="info-box-content">
          <span class="info-box-text text-muted">On-Going Events</span>
          <span class="info-box-number h4 mb-0"><?= $ongoingEvents ?></span>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-2">
    <div class="col-md-12">
      <div class="card card-outline card-primary">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title mb-0 font-weight-bold"><i class="fas fa-bolt text-primary mr-2"></i>Quick Actions</h5>
        </div>
        <div class="card-body d-flex flex-wrap" style="gap:0.75rem;">
          <a href="<?= e(base_url) ?>admin/?page=event" class="btn btn-primary btn-rounded"><i class="fas fa-calendar-plus mr-1"></i> Manage Events</a>
          <a href="<?= e(base_url) ?>admin/?page=audience" class="btn btn-outline-primary btn-rounded"><i class="fas fa-user-plus mr-1"></i> Manage Guests &amp; QR</a>
          <a href="<?= e(base_url) ?>admin/?page=reports" class="btn btn-outline-success btn-rounded"><i class="fas fa-file-alt mr-1"></i> Attendance Reports</a>
          <a href="<?= e(base_url) ?>registrar/" class="btn btn-outline-dark btn-rounded"><i class="fas fa-qrcode mr-1"></i> Open QR Scanner</a>
        </div>
      </div>
    </div>
  </div>
</section>
