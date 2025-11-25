<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_masa->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Masa Tanam</h3>
               </div>
               <div class="card-body">


                  <div class="row">
                     <div class="col-md-12">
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
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->periode_tahun ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class='col-sm-8'>
                        <select <?= $fe->select() ?> class="form-control">
                           <?php for ($t = 2024; $t < date("Y") + 2; $t++) { ?>
                              <option value='<?= $t ?>' <?= $fe->value() == $t ? "selected='selected'" : "" ?>><?= $t."/".($t + 1) ?></option>
                           <?php } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row mb-0">
                     <label class='col-sm-4 col-form-label'>
                     </label>
                     <label class='col-sm-4 col-form-label'>
                        Tanggal Awal
                     </label>
                     <label class='col-sm-4 col-form-label'>
                        Tanggal Akhir
                     </label>
                  </div>


                  <?php for ($i = 1; $i <= 3; $i++) { ?>

                     <div class="form-group row">
                        <?php $fe = $fc->get_control('tanggal_awal_' . $i) ?>
                        <?= $fe->label('col-sm-4 col-form-label') ?>
                        <div class='col-sm-4'>
                           <div class="input-group date" data-target-input="nearest" data>
                              <input <?= $fe->text() ?> class="form-control datetimepicker-input" />
                              <div class="input-group-append" data-target="#<?= $fe->id() ?>" data-toggle="datetimepicker">
                                 <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                           </div>
                           <?= $fe->error() ?>
                        </div>
                        <div class='col-sm-4'>
                           <?php $fe = $fc->get_control('tanggal_akhir_' . $i) ?>
                           <div class="input-group date" data-target-input="nearest" data>
                              <input <?= $fe->text() ?> class="form-control datetimepicker-input" />
                              <div class="input-group-append" data-target="#<?= $fe->id() ?>" data-toggle="datetimepicker">
                                 <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                           </div>
                           <?= $fe->error() ?>
                        </div>
                     </div>
                  <?php } ?>
                  <!-- <div class="form-group row mb-0">
                     <div class='col-sm-6'></div>
                     <?php $fe = $fc->get_control('tanggal_akhir_3') ?>
                     <?= $fe->label('col-sm-6 col-form-label') ?>
                  </div>
                  <div class="form-group row">
                     <div class='col-sm-6'></div>
                     <div class='col-sm-6'>
                        <div class="input-group date" data-target-input="nearest" data>
                           <input <?= $fe->text() ?> class="form-control datetimepicker-input" />
                           <div class="input-group-append" data-target="#<?= $fe->id() ?>" data-toggle="datetimepicker">
                              <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                           </div>
                        </div>
                        <?= $fe->error() ?>
                     </div>
                  </div> -->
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
<!-- <script src="<?= RES_URL ?>/js/app-tanggal.js"></script> -->