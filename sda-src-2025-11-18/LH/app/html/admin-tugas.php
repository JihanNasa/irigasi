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
					<th>Jabatan</th>
					<th>Tugas</th>
					<th>Tgl Mulai</th>
					<th>Tgl Berakhir</th>
				</tr>
			</thead>
			<tbody>
				<?php while ($row = $this->res->fetchArray()) { ?>
				<tr id="<?= $row['id_user'] ?>">
					<td><?= $this->seqno++ ?></td>
					<td><a href="user/?id_user=<?= $row['id_user'].'&'.current_url_link() ?>"
						class="btn btn-link p-0"><?= $row['member_name'] ?></a></td>
               <td><?= $row['member_jabatan'] ?></td>
					<td><?= $row['tugas_note'] ?></td>
					<td><?= $row['tugas_mulai'] ?></td>
					<td><?= $row['tugas_selesai'] ?></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	<!-- <div>
		<a class="btn btn-primary"
			href="<?= site_url('add/?').current_url_link() ?>"><i
			class="fas fa-sm fa-plus"></i> Tambah</a>
	</div> -->
</div>
<!-- End Page Content /.container-fluid -->

