<!-- Begin Page Content -->
<div class="container-fluid">

   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_user->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Login ID</h3>
               </div>
               <div class="card-body">

                  <div class="form-group row">
                     <?php $fe = $fc->user_name ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <div class="input-group">
                           <input <?= $fe->text() ?> class="form-control">
                           <div class="input-group-append">
                              <div class="input-group-text btn btn-warning">
                                 <input <?= $fc->user_active->checkbox() ?> class="mr-2">
                                 <?= $fc->user_active->label("form-check-label") ?>
                              </div>
                           </div>
                        </div>
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->id_group ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <select <?= $fe->select() ?> class="form-control custom-select w-100" onchange="document.querySelector('#fc_id_ws').disabled=this.value!=4;">
                           <?php if ($fe->isEmpty()) { ?>
                              <option value=''>-- Pilih --</option>
                           <?php } ?>
                           <?php for ($i = 0; $i < $fe->options()->count(); $i++) { ?>
                              <option value='<?= $fe->options()->getKey($i) ?>' <?= ($fe->options()->getKey($i) == $fe->value() ? "selected" : "") ?>><?= $fe->options()->getValue($i) ?></option>
                           <?php } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->id_ws ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <select <?= $fe->select() ?> class="form-control custom-select w-100" <?= $fc->id_group->value() == 4 ? '' : 'disabled="disabled"' ?>>
                           <?php if ($fe->isEmpty()) { ?>
                              <option value=''>-- Pilih --</option>
                           <?php } ?>
                           <?php for ($i = 0; $i < $fe->options()->count(); $i++) { ?>
                              <option value='<?= $fe->options()->getKey($i) ?>' <?= ($fe->options()->getKey($i) == $fe->value() ? "selected" : "") ?>><?= $fe->options()->getValue($i) ?></option>
                           <?php } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>

               </div>
            </div>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Pegawai</h3>
               </div>
               <div class="card-body">
                  <div class="form-group row">
                     <?php $fe = $fc->member_name ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <input <?= $fe->text() ?> class="form-control">
                        <?= $fe->error() ?>
                     </div>
                  </div>
                  <div class="form-group row">
                     <?php $fe = $fc->member_jabatan ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <input <?= $fe->text() ?> class="form-control">
                        <?= $fe->error() ?>
                     </div>
                  </div>
               </div>
            </div>

            <div class="card card-outline card-primary">
               <div class="card-header">
                  <h3 class="card-title">Password</h3>
               </div>
               <div class="card-body">
<?php if ($this->profile) { ?>
                  <div class="form-group row">
                     <?php $fe = $fc->password_baru ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <input <?= $fe->text() ?> class="form-control password" autocomplete="off">
                        <?= $fe->error() ?>
                     </div>
                  </div>
                  <div class="form-group row">
                     <?php $fe = $fc->password_ulang ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <input <?= $fe->text() ?> class="form-control password" autocomplete="off">
                        <?= $fe->error() ?>
                     </div>
                  </div>
<?php } ?>
                  <div class="form-group row">
                     <?php $fe = $fc->user_password ?>
                     <?= $fe->label('col-sm-3 col-form-label') ?>
                     <div class="col-sm-9">
                        <input <?= $fe->text() ?> class="form-control password" autocomplete="off">
                        <?= $fe->error() ?>
                     </div>
                  </div>
               </div>
            </div>

         </div>
         <div class="col-md-6">

            <div class="card card-outline card-primary">
               <div class="card-header">
                  <h3 class="card-title">Pas Photo</h3>
               </div>
               <div class="card-body">
                  <div class="form-group">
                     <?php $fe = $fc->member_picture ?>
                     <div class="custom-file">
                        <input <?= $fe->file() ?> class="custom-file-input" accept="image/png, image/jpeg" onchange="lh.showFileImg(event,'fc_photo');">
                        <label class="custom-file-label" for='<?= $fe->id() ?>'>Pilih file</label>
                        <input <?= $fe->hidden() ?> class="custom-file-input">
                     </div>
                  </div>
                  <img id="fc_photo" src="<?= ROOT_SITE . $this->pr_user->img_full_path() ?>" class="img-thumbnail mb-2" style="height:16.2rem">
               </div>
            </div>


<?php if ($this->emode == E_MODE_PROFILE) { ?>

            <div class="card card-outline card-primary">
               <div class="card-header">
                  <h3 class="card-title">Informasi Assignment</h3>
               </div>
               <div class="card-body">

<?php if (empty($this->pr_user->tugas_note)) { ?>

                  <div class="form-group row mb-0">
                     <label class='col-sm-3'>Tidak ada.</label>
                  </div>

<?php } else { ?>
                  <div class="form-group row">
                     <label class='col-sm-3 col-form-label'>Tugas</label>
                     <div class="col-sm-9">
                        <textarea class="form-control" disabled><?= htmlspecialchars($this->pr_user->tugas_note, ENT_QUOTES) ?></textarea>
                     </div>
                  </div>
                  <div class="form-group row">
                     <label class='col-sm-3 col-form-label'>Tanggal</label>
                     <div class="col-sm-9 input-group">
                        <input value="<?= htmlspecialchars($this->pr_user->tugas_mulai, ENT_QUOTES) ?>" class="form-control" disabled>
                        <div class="input-group-append input-group-prepend">
                           <span class="input-group-text">S.D.</span>
                        </div>
                        <input value="<?= htmlspecialchars($this->pr_user->tugas_selesai, ENT_QUOTES) ?>" class="form-control" disabled>
                     </div>
                  </div>
                  <div class="form-group row mb-0">
                     <label class='col-sm-3 col-form-label'>Pemberi Tugas</label>
                     <div class="col-sm-9">
                        <input value="<?= htmlspecialchars($this->pr_user->penanggung_jawab, ENT_QUOTES) ?>" class="form-control" disabled>
                     </div>
                  </div>
<?php } ?>

               </div>
            </div>
<?php } ?>


         </div>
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
