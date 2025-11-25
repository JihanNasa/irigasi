<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_faktor->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Daerah Irigasi</h3>
               </div>
               <div class="card-body">


                  <div class="row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <?php $fe = $fc->id_irigasi ?>
                           <?= $fe->label() ?>
                           <select <?= $fe->select() ?> class="form-control select2">
                              <?php if ($fe->options() != null) { ?>
                                 <option value='<?= $fe->options()->getKey(0) ?>' selected='selected'><?= $fe->options()->getValue(0) ?></option>
                              <?php } ?>
                           </select>
                           <?= $fe->error() ?>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <?php $fe = $fc->id_masa ?>
                           <?= $fe->label() ?>
                           <select <?= $fe->select() ?> class="form-control select2">
                              <?php if ($fe->options() != null) { ?>
                                 <option value='<?= $fe->options()->getKey(0) ?>' selected='selected'><?= $fe->options()->getValue(0) ?></option>
                              <?php } ?>
                           </select>
                           <?= $fe->error() ?>
                        </div>
                     </div>
                  </div>

               </div>
            </div>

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

      <?php if ($this->emode == E_MODE_EDIT) { ?>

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

                     <?php while (($r = $this->row->fetchRow()) != null) {
                         if ($r[3] <= 5) { ?>
                        <div class="form-group row">
                           <?php $fe = $fc->get_control("satuan_" . $r[0]) ?>
                           <?= $fe->label('col-sm-9 col-form-label') ?>
                           <div class="col-sm-3">
                              <input <?= $fe->text() ?> class="form-control lh-input-debit">
                              <?= $fe->error() ?>
                           </div>
                        </div>
                     <?php }
                         } ?>

                  </div>
               </div>

            </div>
         </div>

      <?php } ?>


   </form>

</div>

<script src="<?= RES_URL ?>/js/ws-app-bendung.js"></script>