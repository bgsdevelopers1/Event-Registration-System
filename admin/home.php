<?php
$nowSql = date('Y-m-d H:i:s');
$totalEvents = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list', array(), 0);
$totalAudience = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_audience', array(), 0);
$finishedEvents = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE datetime_end <= ?', array($nowSql), 0);
$ongoingEvents = (int) $conn->fetchValue('SELECT COUNT(*) FROM event_list WHERE ? BETWEEN datetime_start AND datetime_end', array($nowSql), 0);
?>
<h1>Welcome to <?= e($_settings->info('name')) ?></h1>
<hr>
<section class="content">
  <div class="row">
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box">
        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-th-list"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Events</span>
          <span class="info-box-number"><?= $totalEvents ?></span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box mb-3">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-users"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Listed Audience</span>
          <span class="info-box-number"><?= $totalAudience ?></span>
        </div>
      </div>
    </div>
    <div class="clearfix hidden-md-up"></div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box mb-3">
        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check-circle"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Finished Events</span>
          <span class="info-box-number"><?= $finishedEvents ?></span>
        </div>
      </div>
    </div>
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box mb-3">
        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">On-Going Events</span>
          <span class="info-box-number"><?= $ongoingEvents ?></span>
        </div>
      </div>
    </div>
  </div>
</section>
