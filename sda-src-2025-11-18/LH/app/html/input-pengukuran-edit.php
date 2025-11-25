<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_pengukuran->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Pencatatan Debit Bangunan</h3>
               </div>
               <div class="card-body">

                  <div class="form-group row">
                     <?php $fe = $fc->id_bangunan ?>
                     <?= $fe->label('col-sm-5 col-form-label') ?>
                     <div class="col-sm-7">
                        <select <?= $fe->select() ?> class="form-control select2">
                           <?php if (($fo = $fe->options()) != null) {
                               for ($i = 0; $i < $fo->count(); $i++) { ?>
                                 <option value='<?= $fo->getKey($i) ?>' <?= ($fo->getKey($i) == $fe->value()) ? "selected='selected'" : "" ?>><?= $fo->getValue($i) ?></option>
                           <?php }
                               } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>
                  <div class="form-group row">
                     <?php $fe = $fc->tanggal ?>
                     <?= $fe->label('col-sm-5 col-form-label') ?>
                     <div class="col-sm-7">
                        <div class="input-group date" data-target-input="nearest" data>
                           <input <?= $fe->text() ?> class="form-control datetimepicker-input" />
                           <div class="input-group-append" data-target="#<?= $fe->id() ?>" data-toggle="datetimepicker">
                              <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                           </div>
                        </div>
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->id_mantri ?>
                     <?= $fe->label('col-sm-5 col-form-label') ?>
                     <div class="col-sm-7">
                        <select <?= $fe->select() ?> class="form-control select2">
                           <?php if ($fe->options() != null) { ?>
                              <option value='<?= $fe->options()->getKey(0) ?>' selected='selected'><?= $fe->options()->getValue(0) ?></option>
                           <?php } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>


                  <div class="form-group row">
                     <?php $fe = $fc->status ?>
                     <?= $fe->label('col-sm-5 col-form-label') ?>
                     <div class="col-sm-7">
                        <select <?= $fe->select() ?> class="form-control">
                           <option value='1' <?= $fe->value() == 1 ? "selected='selected'" : "" ?>>Normal</option>
                           <option value='2' <?= $fe->value() == 2 ? "selected='selected'" : "" ?>>Pintu Air Tertutup</option>
                           <option value='3' <?= $fe->value() == 3 ? "selected='selected'" : "" ?>>Tidak Diukur</option>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>
                  <div class="form-group row">
                     <?php $fe = $fc->tinggi_air ?>
                     <?= $fe->label('col-sm-5 col-form-label') ?>
                     <div class="col-sm-7 input-group">
                        <input <?= $fe->text() ?> class="form-control lh-input-luas">
                        <div class="input-group-append">
                           <div class="input-group-text">cm</div>
                        </div>
                        <?= $fe->error() ?>
                     </div>
                  </div>
                  <div class="form-group row">
                     <?php $fe = $fc->debit ?>
                     <?= $fe->label('col-sm-5 col-form-label') ?>
                     <div class="col-sm-7 input-group">
                        <input <?= $fe->text() ?> class="form-control lh-input-debit">
                        <div class="input-group-append">
                           <div class="input-group-text">l/det</div>
                        </div>
                        <?= $fe->error() ?>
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

   </form>

</div>

<script src="<?= RES_URL ?>/js/ws-app-bendung.js"></script>
<script src="<?= RES_URL ?>/js/app-pengukuran.js"></script>