<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $this->title." | ".$this->web_title ?></title>

  <meta name="description" content="">
  <meta name="author" content="luk165@gmail.com">

  <!--  favicon size: 16x16 px -->
  <link rel="shortcut icon" href="<?= ROOT_SITE ?>/res/img/favicon.ico">

  <!-- Custom fonts for this template-->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/google-fonts/nunito.css">

  <!-- select2 -->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/select2/css/select2.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/bootstrap-icheck/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/adminlte3/css/adminlte.min.css">
  <!-- Autocomplete -->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/auto-complete/auto-complete.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/toastr/toastr.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?= VENDOR_URL ?>/bootstrap-tempusdominus/css/tempusdominus-bootstrap-4.min.css">
  <!-- Password -->
  <link rel="stylesheet" href="<?= ROOT_SITE ?>/res/css/password.css">

  <!-- jQuery -->
  <script src="<?= VENDOR_URL ?>/jquery/jquery.min.js"></script>
  <!-- Select 2 -->
  <script src="<?= VENDOR_URL ?>/select2/js/select2.min.js"></script>

  <!-- LH -->
  <script src="<?= ROOT_SITE ?>/res/js/lh.js"></script>

  <script>var URLPATHBASE = '<?= ROOT_SITE ?>';</script>

</head>
<body class="hold-transition sidebar-mini layout-fixed <?= $this->body_classes() ?>">
<div class="wrapper">

<?php include_once __DIR__.'/topbar.php'; ?>

<?php include_once __DIR__.'/sidebar.php'; ?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

<!-- Content Header (Page header) -->
<div class="content-header">
    <div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-12">
        <h1 class="m-0"><?= $this->title ?></h1>
        </div><!-- /.col -->
    </div><!-- /.row -->
    </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
<!-- content -->

<?php $this->content_html(); ?>

</section>
<!-- /.content -->

</div>
<!-- /.content-wrapper -->

<footer class="main-footer">
    <strong>Copyright &copy; 2024 DSDA &lt;<a href="mailto:aplikasi.opirigasi@gmail.com">aplikasi.opirigasi@gmail.com</a>&gt;</strong>
    <div class="float-right d-none d-sm-inline-block">
        <i>This page is generated in</i> <?= $this->ses->elapsed() ?>
    </div>
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
<!-- Control sidebar content goes here -->
</aside>
<!-- /.control-sidebar -->


</div>
<!-- ./wrapper -->

<!-- jQuery UI 1.11.4 -->
<!-- <script src="<?= VENDOR_URL ?>/jquery-ui/jquery-ui.min.js"></script> -->
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<!-- <script>
  $.widget.bridge('uibutton', $.ui.button)
</script> -->
<!-- Popper -->
<script src="<?= VENDOR_URL ?>/popper/umd/popper.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?= VENDOR_URL ?>/bootstrap/js/bootstrap.min.js"></script>
<!-- ChartJS -->
<!-- <script src="plugins/chart.js/Chart.min.js"></script> -->
<!-- Sparkline -->
<!-- <script src="plugins/sparklines/sparkline.js"></script> -->
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?= VENDOR_URL ?>/moment/moment.min.js"></script>
<script src="<?= VENDOR_URL ?>/bootstrap-tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- overlayScrollbars -->
<!-- <script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script> -->
<!-- AdminLTE App -->
<script src="<?= VENDOR_URL ?>/adminlte3/js/adminlte.min.js"></script>
<!-- Toastr -->
<script src="<?= VENDOR_URL ?>/toastr/toastr.min.js"></script>
<!-- inputmask -->
<script src="<?= VENDOR_URL ?>/inputmask/inputmask.min.js"></script>

<input id='__is_Loaded' type='hidden' value='1'>
<input id='__ok_message' type='hidden' value='<?= (isset($this->exit_msg['msg']) ? $this->exit_msg['msg'] : '') ?>'>
<input id='__error_message' type='hidden' value='<?= (isset($this->exit_msg['err']) ? $this->exit_msg['err'] : '') ?>'>

<!-- nav search -->
<script src="<?= RES_URL ?>/js/nav-search-page.js"></script>
<script src="<?= RES_URL ?>/js/lh-select2-persistent-search.js"></script>
<!-- mi -->
<script src="<?= RES_URL ?>/js/app.js"></script>


</body>
</html>
