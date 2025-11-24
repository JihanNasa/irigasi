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
					<th>Kode Petak Tersier</th>
					<th>Bangunan</th>
					<th>Luas Fungsional (Ha)</th>
					<th>Luas Potensial (Ha)</th>
					<th>Wilayah Sungai</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_petak'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="edit/?id=<?= $row['id_petak'].'&'.current_url_link() ?>"
						class="btn btn-link p-0"><?= $row['kode_petak'] ?></a></td>
                  <td><?= $row['nama_bangunan'] ?></td>
                  <td><?= str2($row['luas_tanah']) ?></td>
                  <td><?= str2($row['luas_potensial']) ?></td>
                  <td><?= $row['nama_ws'] ?></td>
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

