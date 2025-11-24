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
					<th>Tanggal</th>
					<th>Bangunan</th>
					<th>Masa Tanam</th>
					<th>Mantri / Juru</th>
					<th>Wilayah Sungai</th>
					<th>Edit Terakhir</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_keputusan'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="edit/?id=<?= $row['id_keputusan'].'&'.current_url_link() ?>"
               class="btn btn-link p-0"><?= $row['tanggal'] ?></a></td>
					<td><?= $row['nama_bangunan'] ?></td>
					<td><?= $row['periode_tanam'] ?></td>
					<td><?= $row['member_create'] ?></td>
					<td><?= $row['nama_ws'] ?></td>
					<td><?= $row['member_update'] ?></td>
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

