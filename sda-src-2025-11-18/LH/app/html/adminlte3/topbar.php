  <!-- Navbar -->
  <style>
    .nav-item .breadcrumb {
      margin-bottom: 0px;
      padding: 8px 0px 0px 0px;
      background-color: transparent;
    }
  </style>
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item">
        <ol class="breadcrumb">
          <li class="breadcrumb-item active"><a href="<?= (empty(ROOT_SITE) ? "/" : ROOT_SITE) ?>">Home</a></li>
<?php foreach (explode("/", str_replace("_", " ", SCRIPT_PATH)) as $p) {
    if ($p != "") {?>
          <li class="breadcrumb-item"><?= ucwords($p) ?></li>
<?php }
    } ?>
        </ol>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      <li class="nav-item dropdown">
         <p class="nav-link" style="margin-bottom: -8px"><?= $this->ses->get_uid() == UID_GUEST ? "" : "WS: ".$this->ses->duser->nama_ws ?></p>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <!-- <i class="far fa-comments"></i>
                  <span class="badge badge-danger navbar-badge">3</span> -->
          <div class="image">
            <img src="<?= $this->avatar() ?>" width="24" class="img-circle elevation-2" style="margin-top: -8px" alt="User Image">
          </div>
        </a>
        <!--  action="<?= ROOT_SITE."/user/list"?>" -->
        <div class="dropdown-menu">
          <div class="dropdown-item pb-0">
            <form class="small ml-1" method="post" enctype="multipart/form-data" autocomplete="off" novalidate>
              <?= $this->ses->auto_anti_forgery() ?>
              <div class="form-group row mb-1">
                <?php $fe = $this->fc->login_id ?>
                <?= $fe->label() ?>
                <input <?= $fe->text() ?> class="form-control-sm w-100" autocomplete="off">
                <?= $fe->error() ?>
              </div>
              <div class="form-group row mb-2">
                <?php $fe = $this->fc->password ?>
                <?= $fe->label() ?>
                <input <?= $fe->text() ?> class="form-control-sm w-100 password" autocomplete="off">
                <?= $fe->error() ?>
              </div>
              <div class="form-group row mb-1">
                <?php $fe = $this->fc->login ?>
                <input <?= $fe->submit() ?> class="btn btn-primary btn-sm" />
              </div>
            </form>
          </div>
<?php if ($this->ses->get_uid() != UID_GUEST) { ?>
          <div class="dropdown-divider"></div>
          <a href="<?= ROOT_SITE."/admin/user/logout" ?>" class="dropdown-item dropdown-footer">Logout</a>
<?php } ?>
        </div>
      </li>
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <!-- <li class="nav-item">
              <a class="nav-link" data-widget="control-sidebar" data-controlsidebar-slide="true" href="#" role="button">
                  <i class="fas fa-th-large"></i>
              </a>
          </li> -->
    </ul>
  </nav>
  <!-- /.navbar -->