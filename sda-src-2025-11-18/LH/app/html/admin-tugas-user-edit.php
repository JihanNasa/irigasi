<!-- Begin Page Content -->
<div class="container-fluid">

   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_user->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Assignment</h3>
               </div>
               <div class="card-body">

                 <div class="form-group">
                     <?php $fe = $fc->id_pimpinan_user ?>
                     <?= $fe->label() ?>
                     <select <?= $fe->select() ?> class="form-control select2">
                        <?php if ($fe->options() != null) { ?>
                           <option value='<?= $fe->options()->getKey(0) ?>' selected='selected'><?= $fe->options()->getValue(0) ?></option>
                        <?php } ?>
                     </select>
                     <?= $fe->error() ?>
                  </div>


                  <div class="form-group">
                     <?php $fe = $fc->tugas_note ?>
                     <?= $fe->label() ?>
                     <textarea <?= $fe->textarea() ?> class="form-control" rows="4"><?= $fe->html_value() ?></textarea>
                     <?= $fe->error() ?>
                  </div>

                  <div class="row">
                     <div class="col-md-6">

                        <div class="form-group">
                           <?php $fe = $fc->tugas_mulai ?>
                           <?= $fe->label() ?>
                           <div class="input-group date" data-target-input="nearest" data>
                              <input <?= $fe->text() ?> class="form-control datetimepicker-input" />
                              <div class="input-group-append" data-target="#<?= $fe->id() ?>" data-toggle="datetimepicker">
                                 <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                           </div>
                           <?= $fe->error() ?>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <?php $fe = $fc->tugas_selesai ?>
                           <?= $fe->label() ?>
                           <div class="input-group date" data-target-input="nearest" data>
                              <input <?= $fe->text() ?> class="form-control datetimepicker-input" />
                              <div class="input-group-append" data-target="#<?= $fe->id() ?>" data-toggle="datetimepicker">
                                 <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                              </div>
                           </div>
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

   </form>

</div>

<script src="<?= RES_URL ?>/js/app-tugas-user.js"></script>