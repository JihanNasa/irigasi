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
					<th>Periode Tahun</th>
					<th>Daerah Irigasi</th>
					<th>MT1</th>
					<th>MT2</th>
					<th>MT3</th>
					<th>Wilayah Sungai</th>
					<th>Update Terakhir</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_masa'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="edit/?id=<?= $row['id_masa'].'&'.current_url_link() ?>"
						class="btn btn-link p-0"><?= $row['periode_tahun'].'/'.($row['periode_tahun'] + 1) ?></a></td>
					<td><?= $row['nama_irigasi'] ?></td>
					<td><?= $row['mt1'] ?></td>
					<td><?= $row['mt2'] ?></td>
					<td><?= $row['mt3'] ?></td>
					<td><?= $row['nama_ws'] ?></td>
					<td><?= $row['member_update'] ?></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
   <?php if ($this->gid <= GID_UPTD) { ?>
	<div>
		<a class="btn btn-primary"
			href="<?= site_url('add/?').current_url_link() ?>"><i
			class="fas fa-sm fa-plus"></i> Tambah</a>
	</div>
   <?php } ?>
</div>
<!-- End Page Content /.container-fluid -->

