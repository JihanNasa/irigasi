<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <?php if ($this->emode == E_MODE_EDIT) { ?>
         <!-- max file size 4MB 4*1024*1024 -->
         <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
         <?= $this->ses->auto_anti_forgery() ?>
         <input <?= $fc->id_faktor->hidden() ?>>

         <div class="row">
            <div class="col-md-6">


               <div class="card card-outline card-primary">

                  <div class="card-header">
                     <div class="row">
                        <div class="col-md-6">
                           <h3 class="card-title">
                              Uraian
                           </h3>
                        </div>
                        <div class="col-md-6">
                           <h3 class="card-title float-right">
                              Koefisien Kebutuhan Air
                           </h3>
                        </div>
                     </div>
                  </div>
                  <div class="card-body">

                     <?php while (($r = $this->row->fetchRow()) != null) { ?>
                        <div class="form-group row">
                           <?php $fe = $fc->get_control("satuan_" . $r[0]) ?>
                           <?= $fe->label('col-sm-9 col-form-label') ?>
                           <div class="col-sm-3">
                              <input <?= $fe->text() ?> class="form-control lh-input-debit">
                              <?= $fe->error() ?>
                           </div>
                        </div>
                     <?php } ?>

                  </div>
               </div>

            </div>
         </div>

      <?php } ?>

      <div class="row">
         <div class="col-md-6">

            <div class="row">

               <?php if ($fc->btn_hapus) { ?>
                  <div class="col">
                     <div class="input-group">
                        <div class="input-group-prepend">
                           <div class="input-group-text">
                              <input <?= $fc->check_hapus->checkbox() ?> class="lh-cbfordelete">
                           </div>
                        </div>
                        <input <?= $fc->btn_hapus->submit() ?> class="form-control btn btn-danger" disabled='disabled'>
                     </div>
                  </div>
               <?php } ?>

               <?php if ($fc->btn_tutup) { ?>
                  <div class="col">
                     <div class="form-group">
                        <a href="<?= ROOT_SITE . last_url_link() ?>" class="form-control btn btn-secondary"><?= $fc->btn_tutup->label() ?></a>
                     </div>
                  </div>
               <?php } ?>

               <?php if ($fc->btn_simpan) { ?>
                  <div class="col">
                     <div class="form-group">
                        <input <?= $fc->btn_simpan->submit() ?> class="form-control btn btn-warning">
                     </div>
                  </div>
               <?php } ?>

            </div>


         </div>

      </div>

   </form>

</div>

<script src="<?= RES_URL ?>/js/app-bendung.js"></script>