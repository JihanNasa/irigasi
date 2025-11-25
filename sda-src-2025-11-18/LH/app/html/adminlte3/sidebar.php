  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
     <!-- Brand Logo -->
     <a href="<?= ROOT_SITE ?>" class="brand-link">
        <img src="<?= ROOT_SITE ?>/res/img/favicon.svg" alt="" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">DSDA Jabar</span>
     </a>

     <!-- Sidebar -->
     <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
           <div class="image">
              <img src="<?= $this->avatar() ?>" class="img-circle elevation-2" alt="User Image">
           </div>
           <div class="info">
              <a href="<?= iif(current_url_in(AP_USER_PROFILE), "", ROOT_SITE.($this->uid > UID_GUEST ? AP_USER_PROFILE."/?" . current_url_link() : "/")) ?>" class="d-block"><?= $this->uname ?></a>
           </div>
        </div>

        <!-- SidebarSearch Form -->
        <!-- <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      -->

        <!-- Sidebar Menu -->
        <nav class="mt-2" >
           <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
              <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
              <li class="nav-item <?= iif(SCRIPT_PATH == '', 'menu-open') ?>">
                 <a href="<?= (empty(ROOT_SITE) ? "/" : ROOT_SITE) ?>" class="nav-link <?= iif(SCRIPT_PATH == '', 'active') ?>">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>
                       Dashboard
                       <i class="right"></i>
                    </p>
                 </a>
                 <!-- <ul class="nav nav-treeview">
                    <li class="nav-item">
                       <a href="<?= ROOT_SITE ?>" class="nav-link <?= iif(SCRIPT_PATH == '', 'active') ?>">
                          <i class="far fa-circle nav-icon"></i>
                          <p>Dashboard</p>
                       </a>
                    </li>
                 </ul> -->
              </li>
              <?php if ($this->uid > UID_GUEST) { ?>


                 <li class="nav-item <?= iif(current_url_in(AP_REFS), 'menu-open') ?>">
                    <a href="#" class="nav-link <?= iif(current_url_in(AP_REFS), 'active') ?>">
                       <i class="nav-icon fas fa-house-damage"></i>
                       <p>
                          Data Referensi
                          <i class="fas fa-angle-left right"></i>
                       </p>
                    </a>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REFSSUMBER ?>" class="nav-link <?= iif(current_url_in(AP_REFSSUMBER), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Sumber Air</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REFSIRIGASI ?>" class="nav-link <?= iif(current_url_in(AP_REFSIRIGASI), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Daerah Irigasi</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REFSBENDUNG ?>" class="nav-link <?= iif(current_url_in(AP_REFSBENDUNG), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Bangunan Utama</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REFSSALURAN ?>" class="nav-link <?= iif(current_url_in(AP_REFSSALURAN), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Saluran</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REFSKONTROL ?>" class="nav-link <?= iif(current_url_in(AP_REFSKONTROL), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Bangunan Pengatur</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REFSPELENGKAP ?>" class="nav-link <?= iif(current_url_in(AP_REFSPELENGKAP), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                           <i class="far fa-circle nav-icon"></i>
                           <p>Bangunan Pelengkap</p>
                        </a>
                     </li>
                     <li class="nav-item">
                        <a href="<?= ROOT_SITE . AP_REFSPETAK ?>" class="nav-link <?= iif(current_url_in(AP_REFSPETAK), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                           <i class="far fa-circle nav-icon"></i>
                           <p>Petak Tersier</p>
                        </a>
                     </li>
                    </ul>
                 </li>

                 <li class="nav-item <?= iif(current_url_in(AP_INPUT), 'menu-open') ?>">
                    <a href="#" class="nav-link <?= iif(current_url_in(AP_INPUT), 'active') ?>">
                       <i class="nav-icon fas fa-marker"></i>
                       <p>
                          Data Masukan
                          <i class="fas fa-angle-left right"></i>
                       </p>
                    </a>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTMASA ?>" class="nav-link <?= iif(current_url_in(AP_INPUTMASA), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Masa Tanam</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTFAKTOR ?>" class="nav-link <?= iif(current_url_in(AP_INPUTFAKTOR), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Koefisien Kebutuhan Air</p>
                          </a>
                       </li>

                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTTUSULAN ?>" class="nav-link <?= iif(current_url_in(AP_INPUTTUSULAN), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Usulan Luas Tanam</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTKEPUTUSAN ?>" class="nav-link <?= iif(current_url_in(AP_INPUTKEPUTUSAN), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Keputusan Komisi Irigasi</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTRENCANA ?>" class="nav-link <?= iif(current_url_in(AP_INPUTRENCANA), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Rencana Tanam</p>
                          </a>
                       </li>
                       <!-- <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTREALISASI ?>" class="nav-link <?= iif(current_url_in(AP_INPUTREALISASI), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Realisasi Tanam</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTUSULAN ?>" class="nav-link <?= iif(current_url_in(AP_INPUTUSULAN), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Rencana Kebutuhan Air</p>
                          </a>
                       </li> -->
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTPENGUKURAN ?>" class="nav-link <?= iif(current_url_in(AP_INPUTPENGUKURAN), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Pencatatan Q Bangunan</p>
                          </a>
                       </li>
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTSETENGAH ?>" class="nav-link <?= iif(current_url_in(AP_INPUTSETENGAH), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Penetapan Pemberian Air</p>
                          </a>
                       </li>
                       <!-- <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_INPUTDISETUJUI ?>" class="nav-link <?= iif(current_url_in(AP_INPUTDISETUJUI), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Perhitungan Faktor K</p>
                          </a>
                       </li> -->
                    </ul>
                 </li>

                 <li class="nav-item <?= iif(current_url_in(AP_REPORT), 'menu-open') ?>">
                    <a href="#" class="nav-link <?= iif(current_url_in(AP_REPORT), 'active') ?>">
                       <i class="nav-icon fas fas fa-paperclip"></i>
                       <p>
                          Laporan
                          <i class="fas fa-angle-left right"></i>
                       </p>
                    </a>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO1 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO1), 'active') ?><?= iif($this->g_right(GID_MANTRI), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O1</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO2 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO2."/"), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O2</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO3 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO3), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O3</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO4 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO4), 'active') ?><?= iif($this->g_right(GID_MANTRI), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O4</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO5 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO5), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O5</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO6 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO6), 'active') ?><?= iif($this->g_right(GID_MANTRI), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O6</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO7 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO7), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O7</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO8 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO8), 'active') ?><?= iif($this->g_right(GID_MANTRI), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O8</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORTO9 ?>" class="nav-link <?= iif(current_url_in(AP_REPORTO9), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O9</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORT10 ?>" class="nav-link <?= iif(current_url_in(AP_REPORT10), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O10</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORT11 ?>" class="nav-link <?= iif(current_url_in(AP_REPORT11), 'active') ?><?= iif($this->g_right(GID_UPTD), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O11</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_REPORT12 ?>" class="nav-link <?= iif(current_url_in(AP_REPORT12), 'active') ?><?= iif($this->g_right(GID_DINAS), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Blanko O12</p>
                          </a>
                       </li>
                    </ul>
                 </li>


                 <li class="nav-item <?= iif(current_url_in(AP_ADMIN), 'menu-open') ?>">
                    <a href="#" class="nav-link <?= iif(current_url_in(AP_ADMIN), 'active') ?>">
                       <i class="nav-icon fas fa-user"></i>
                       <p>
                          Admin
                          <i class="fas fa-angle-left right"></i>
                       </p>
                    </a>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_USER ?>" class="nav-link <?= iif(current_url_in(AP_USER), 'active') ?><?= iif($this->g_right(GID_SUPER), '', ' disabled') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>User</p>
                          </a>
                       </li>
                    </ul>
                    <ul class="nav nav-treeview">
                       <li class="nav-item">
                          <a href="<?= ROOT_SITE . AP_TUGAS ?>" class="nav-link <?= iif(current_url_in(AP_TUGAS), 'active') ?>">
                             <i class="far fa-circle nav-icon"></i>
                             <p>Assignment</p>
                          </a>
                       </li>
                    </ul>
                  </li>
                  
                 <?php if (SCRIPT_PATH == '' && $this->uid == UID_ADMIN) { ?>

                    <li class="nav-item" id="form-shp">
                       <a href="#" class="nav-link">
                          <i class="nav-icon"></i>
                          <p>
                             Upload SHP
                             <i class="fas fa-angle-left right"></i>
                          </p>
                       </a>
                       <ul class="nav nav-treeview">
                          <li class="nav-item">


                             <form method="post" enctype="multipart/form-data" autocomplete="off" novalidate>
                                <?= $this->ses->auto_anti_forgery() ?>

                                <div class="form-group mb-1">
                                   <?php $fe = $this->fc->shp ?>
                                   <div class="custom-file">
                                      <input <?= $fe->file() ?> class="custom-file-input" accept="application/zip" onchange="lh.showFileImg(event);">
                                      <label class="custom-file-label" for='<?= $fe->id() ?>'>Pilih file shp</label>
                                      <input <?= $fe->hidden() ?> class="custom-file-input">
                                   </div>
                                </div>
                                <div class="form-group">
                                   <?php $fe = $this->fc->upload ?>
                                   <input <?= $fe->submit() ?> class="btn btn-primary btn-sm" />
                                </div>

                             </form>




                          </li>
                       </ul>
                    </li>

                 <?php } ?>

                  <li class="nav-item">
                     <a href="https://sikopi.cloud" target="new" class="nav-link btn btn-outline-primary text-left" style="text-align: center !important;">
                        <img src="<?= ROOT_SITE ?>/res/img/sikopi-logo.png" class="nav-icon" alt="SiKOPI">
                        <p style="width: auto;">SiKOPI<img src="<?= ROOT_SITE ?>/res/img/sikopi-space.png" class="nav-icon"></p>
                     </a>
                  </li>

              <?php } ?>
           </ul>





        </nav>
        <!-- /.sidebar-menu -->
     </div>
     <!-- /.sidebar -->
  </aside>

  <style>
     .sidebar-collapse #form-shp {
        display: none;
     }
  </style>