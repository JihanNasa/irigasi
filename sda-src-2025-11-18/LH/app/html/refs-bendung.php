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
					<th>Nomenklatur</th>
					<th>Jumlah Pintu</th>
					<th>Kondisi</th>
					<th>Luas Sawah</th>
					<th>Jumlah Petak</th>
					<th>Q Tercatat</th>
					<th>Q Bangunan</th>
					<th>Masa Tanam</th>
					<th>Wilayah Sungai</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_bangunan'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="edit/?id=<?= $row['id_bangunan'].'&'.current_url_link() ?>"
						class="btn btn-link p-0"><?= $row['nama_bangunan'] ?></a></td>
               		<td><?= $row['nomenklatur'] ?></td>
					<td><?= $row['jumlah_pintu'] ?></td>
					<td><?= $row['kondisi'] ?></td>
					<td><?= str2($row['luas_sawah']) ?></td>
					<td><?= $row['jumlah_petak'] ?></td>
					<td class='<?= $row['q_tercatat'] > 0 ? "bg-danger" : "" ?>'><?= $row['q_tercatat'] === 0 ? "Sudah" : ($row['q_tercatat'] > 0 ? $row['q_tercatat']." belum" : "")?></td>
					<td><?= str2($row['q_bangunan']) ?></td>
					<td><?= $row['masa_tanam'] ?></td>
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

