<!-- Begin Page Content -->
<div class="container-fluid">
   <?php $fc = $this->fc ?>
   <form method="POST" enctype="multipart/form-data" class="form-horizontal" autocomplete="off" novalidate>

      <div class="row">
         <div class="col-md-6">
            <!-- max file size 4MB 4*1024*1024 -->
            <input type="hidden" name="MAX_FILE_SIZE" value="4194304" />
            <?= $this->ses->auto_anti_forgery() ?>
            <input <?= $fc->id_bangunan->hidden() ?>>

            <div class="card card-outline card-primary">

               <div class="card-header">
                  <h3 class="card-title">Bangunan Pengatur</h3>
               </div>
               <div class="card-body">

                  <div class="form-group row">
                     <?php $fe = $fc->nama_bangunan ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
                        <input <?= $fe->text() ?> class="form-control">
                        <?= $fe->error() ?>
                     </div>
                  </div>
                  <div class="form-group row">
                     <?php $fe = $fc->nomenklatur ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
                        <input <?= $fe->text() ?> class="form-control">
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->id_jenis_bangunan ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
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
                     <?php $fe = $fc->jumlah_pintu ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
                        <select <?= $fe->select() ?> class="form-control custom-select w-100">
                           <?php for ($i = 1; $i < 9; $i++) { ?>
                              <option value='<?= $i ?>' <?= ($i == $fe->value() ? "selected" : "") ?>><?= $i ?></option>
                           <?php } ?>
                        </select>
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->kondisi ?>
                     <?= $fe->label('col-sm-4 col-form-label') ?>
                     <div class="col-sm-8">
                        <input <?= $fe->text() ?> class="form-control">
                        <?= $fe->error() ?>
                     </div>
                  </div>

                  <div class="form-group row">
                     <?php $fe = $fc->id_bangunan_rel ?>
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
                     <?php $fe = $fc->id_saluran ?>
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
                     <?php $fe = $fc->desa ?>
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

               </div>
            </div>

         </div>
         <div class="col-md-6">

            <div class="card card-outline card-primary">
               <div class="card-header">
                  <h3 class="card-title">Photo Lokasi</h3>
               </div>
               <div class="card-body">
                  <div class="form-group">
                     <?php $fe = $fc->bangunan_picture ?>
                     <div class="custom-file">
                        <input <?= $fe->file() ?> class="custom-file-input" accept="image/png, image/jpeg" onchange="lh.showFileImg(event,'fc_photo');">
                        <label class="custom-file-label" for='<?= $fe->id() ?>'>Pilih file</label>
                        <input <?= $fe->hidden() ?> class="custom-file-input">
                     </div>
                  </div>
                  <img id="fc_photo" src="<?= ROOT_SITE . $this->tb_bangunan->img_full_path() ?>" class="img-thumbnail mb-2" style="height:16.2rem">
               </div>
            </div>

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

<script src="<?= RES_URL ?>/js/ws-app-bendung.js"></script>
