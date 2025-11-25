<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_rencana->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Bangunan</h3>
               </div>
               <div class="card-body">




                  <div class="form-group">
                     <?php $fe = $fc->id_bangunan ?>
                     <?= $fe->label() ?>
                     <select <?= $fe->select() ?> class="form-control select2">
                        <?php if ($fe->options() != null) { ?>
                           <option value='<?= $fe->options()->getKey(0) ?>' selected='selected'><?= $fe->options()->getValue(0) ?></option>
                        <?php } ?>
                     </select>
                     <?= $fe->error() ?>
                  </div>


                  <div class="row">
                     <div class="col-md-6">

                        <div class="form-group">
                           <?php $fe = $fc->tanggal ?>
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
                           <?php $fe = $fc->faktor_tersier ?>
                           <?= $fe->label() ?>
                           <input <?= $fe->text() ?> class="form-control lh-input-debit">
                           <?= $fe->error() ?>
                        </div>
                     </div>


                  </div>

                  <div class="form-group">
                     <?php $fe = $fc->id_mantri ?>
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
            <div class="col-md-12">


               <div class="card card-outline card-primary">

                  <div class="card-header">
                     <div class="row">
                        <div class="col-md-2">
                           <h3 class="card-title">
                              Petak Tersier
                           </h3>
                        </div>
                        <div class="col-md-2">
                           <h3 class="card-title">
                              Luas Tanam
                           </h3>
                        </div>
                        <div class="col-md-4">
                           <h3 class="card-title">
                              Tanam
                           </h3>
                        </div>
                        <div class="col-md-2">
                           <h3 class="card-title">
                              Luas Kebanjiran
                           </h3>
                        </div>
                        <div class="col-md-2">
                           <h3 class="card-title">
                              Luas Kekeringan
                           </h3>
                        </div>
                     </div>
                  </div>
                  <div class="card-body">

                     <?php $this->row->seek(0);
          while (($r = $this->row->fetchRow()) != null) { ?>
                        <div class="form-group row">
                           <?php $fe = $fc->get_control("luas_" . $r[0]) ?>
                           <?= $fe->label('col-sm-2 col-form-label') ?>
                           <div class="col-sm-2 input-group">
                              <input <?= $fe->text() ?> class="form-control lh-input-luas">
                              <div class="input-group-append">
                                 <div class="input-group-text">ha</div>
                              </div>
                              <?= $fe->error() ?>
                           </div>
                           <?php $fe = $fc->get_control("tanam_" . $r[0]) ?>
                           <div class="col-sm-4">
                              <select <?= $fe->text() ?> class="form-control">
                                 <?php if ($fe->isEmpty()) { ?>
                                    <option value=''></option>
                                 <?php } ?>
                                 <?php $fo = $fe->options();
              for ($i = 0; $i < $fo->count(); $i++) { ?>
                                    <option value='<?= $fo->getKey($i) ?>' <?= $fo->getKey($i) == $fe->value() ? "selected='selected'" : "" ?>><?= $fo->getValue($i) ?></option>
                                 <?php } ?>
                              </select>
                              <?= $fe->error() ?>
                           </div>
                           <?php $fe = $fc->get_control("banjir_" . $r[0]) ?>
                           <div class="col-sm-2 input-group">
                              <input <?= $fe->text() ?> class="form-control lh-input-debit">
                              <div class="input-group-append">
                                 <div class="input-group-text">ha</div>
                              </div>
                              <?= $fe->error() ?>
                           </div>
                           <?php $fe = $fc->get_control("kering_" . $r[0]) ?>
                           <div class="col-sm-2 input-group">
                              <input <?= $fe->text() ?> class="form-control lh-input-debit">
                              <div class="input-group-append">
                                 <div class="input-group-text">ha</div>
                              </div>
                              <?= $fe->error() ?>
                           </div>
                        </div>
                     <?php } ?>

                  </div>
               </div>

            </div>
         </div>

      <?php } ?>



   </form>

</div>

<script src="<?= RES_URL ?>/js/ws-app-bendung.js"></script>