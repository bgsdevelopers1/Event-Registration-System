<?php
require_once __DIR__ . '/sess_auth.php';
?>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $_settings->info('title') != false ? e($_settings->info('title')) . ' | ' : '' ?><?= e($_settings->info('name')) ?></title>
  <link rel="icon" href="<?= e(validate_image($_settings->info('logo'))) ?>" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/fontawesome-free/css/all.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Select2 -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= e(base_url) ?>dist/css/adminlte.css">
  <link rel="stylesheet" href="<?= e(base_url) ?>dist/css/custom.css?v=3">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/summernote/summernote-bs4.min.css">
  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="<?= e(base_url) ?>plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">

  <!-- jQuery -->
  <script src="<?= e(base_url) ?>plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="<?= e(base_url) ?>plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="<?= e(base_url) ?>plugins/sweetalert2/sweetalert2.min.js"></script>
  <!-- Toastr -->
  <script src="<?= e(base_url) ?>plugins/toastr/toastr.min.js"></script>
  <script>
    var _base_url_ = <?= json_encode(base_url) ?>;
  </script>
  <script src="<?= e(base_url) ?>dist/js/script.js"></script>
</head>
