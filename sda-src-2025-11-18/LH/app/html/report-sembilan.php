<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_report->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Daerah Irigasi</h3>
               </div>
               <div class="card-body">

                  <div class="form-group row">
                     <?php $fe = $fc->id_irigasi ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
                        <select <?= $fe->select() ?> class="form-control select2">
                           <?php if ($fe->options() != null) { ?>
                              <option value='<?= $fe->options()->getKey(0) ?>' selected='selected'><?= $fe->options()->getValue(0) ?></option>
                           <?php } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->tanggal ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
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
                     <?php $fe = $fc->q_debit ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8 input-group">
                        <select <?= $fe->select() ?> class="form-control select2">
                           <?php if ($fe->value() != null) { ?>
                              <option value='<?= $fe->value() ?>' selected='selected'><?= $fe->value() ?></option>
                           <?php } ?>
                        </select>
                        <div class="input-group-append">
                           <div class="input-group-text">l/det</div>
                        </div>
                        <?= $fe->error() ?>
                     </div>
                  </div>


               </div>
            </div>

            <div class="row">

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
