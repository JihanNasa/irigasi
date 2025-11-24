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
					<th>Tugas</th>
					<th>Mulai</th>
					<th>Berakhir</th>
					<th>Pemberi Tugas</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_tugas'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="edit/?id_user=<?= $this->pr_user->id ?>&id=<?= $row['id_tugas'].'&'.current_url_link() ?>"
						class="btn btn-link p-0"><?= $row['tugas_note'] ?></a></td>
					<td><?= $row['tugas_mulai'] ?></td>
					<td><?= $row['tugas_selesai'] ?></td>
					<td><?= $row['pemberi_tugas_name'] ?></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>

	<div class="btn-group">
		<a class="btn btn-primary "
			href="<?= "add/?id_user=".$this->pr_user->id.'&'.current_url_link() ?>"><i
			class="fas fa-sm fa-plus"></i> Tambah</a>
		<a class="btn btn-secondary "
			href="<?= ROOT_SITE . last_url_link() ?>">Tutup</a>
	</div>
</div>
<!-- End Page Content /.container-fluid -->

