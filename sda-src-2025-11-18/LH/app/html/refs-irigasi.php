<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Page Heading -->

<?php $this->nspc->html(); ?>

	<div class="table-responsive">
		<table class="table table-bordered table-striped table-hover">
			<!-- 
			onclick="
			var x = event.target;
			if (x.nodeName != 'BUTTON') return;
		    x = x.parentNode.parentNode;
			window.location.assign('edit/?id='+x.id+'&<?= current_url_link() ?>');"
		-->
			<thead class="thead-dark">
				<tr>
					<th>NO</th>
					<th>Nama</th>
					<th>Kode DI</th>
					<th>Luas Potensial (Ha)</th>
					<th>Luas Fungsional (Ha)</th>
					<th>Wilayah Sungai</th>
					<th>Skema</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_irigasi'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="edit/?id=<?= $row['id_irigasi'].'&'.current_url_link() ?>"
						class="btn btn-link p-0"><?= $row['nama_irigasi'] ?></a></td>
               <td><?= $row['kode_di'] ?></td>
               <td><?= str2($row['luas_potensial_ha']) ?></td>
			   <td><?= str2($row['luas_fungsional_ha']) ?></td>
               <td><?= $row['nama_ws'] ?></td>
					<td>
                  <div class="btn-group">
                  <?php $urlnk = ROOT_SITE . $this->tb_di->img_full_path($row['id_irigasi'], 'jaring'); ?>
                  <button class="btn btn-outline-primary" data-toggle="modal" data-target="#modal-skema" 
                     data-judul="Skema Jaringan: <a href='<?= $urlnk ?>' target='_blank'><?= $row['nama_irigasi'] ?></a>" data-url="<?= $urlnk ?>">
                     <i class="fab fa-firstdraft"></i>
                  </button>
                  <?php $urlnk = ROOT_SITE . $this->tb_di->img_full_path($row['id_irigasi'], 'bangun'); ?>
                  <button class="btn btn-outline-success" data-toggle="modal" data-target="#modal-skema" 
                     data-judul="Skema Bangunan: <a href='<?= $urlnk ?>' target='_blank'><?= $row['nama_irigasi'] ?></a>" data-url="<?= $urlnk ?>">
                     <i class="fab fa-buffer"></i>
                  </a>
                  </div>
               </td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	<div>
		<a class="btn btn-primary"
			href="<?= site_url('add/?').current_url_link() ?>"><i
			class="fas fa-sm fa-plus"></i> Tambah</a>
	</div>
</div>
<!-- End Page Content /.container-fluid -->


<div class="modal fade" id="modal-skema">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
      <div class="modal-header">
         <h4 class="modal-title">Skema Jaringan</h4>
         <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
         </button>
      </div>
      <div class="modal-body">
         <img id="modal-img" src="" class="img-fluid mx-auto" style="max-height:600px;">
         <embed id="modal-pdf" type="application/pdf" src="" class="img-fluid mx-auto" style="width:800px;min-height:480px;max-height:600px;">
      </div>
      <div class="modal-footer justify-right">
         <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
      </div>
      <!-- /.modal-content -->
   </div>
   <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<script src="<?= RES_URL ?>/js/app-irigasi.js"></script>
