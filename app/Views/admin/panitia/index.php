<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-stat">
	<div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
		<form class="d-flex gap-2" method="get">
			<input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama panitia..." value="<?= esc($keyword) ?>">
			<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
		</form>
		<a href="<?= base_url('admin/panitia/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Panitia</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>Nama</th><th>NIP</th><th>Jabatan</th><th>Email</th><th>No. HP</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="7" class="text-center text-muted py-3">Belum ada data panitia.</td></tr>
					<?php else: foreach ($list as $i => $row): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td><?= esc($row['nama_panitia']) ?></td>
							<td><?= esc($row['nip']) ?></td>
							<td><?= esc($row['jabatan']) ?></td>
							<td><?= esc($row['email']) ?></td>
							<td><?= esc($row['no_hp']) ?></td>
							<td class="text-end">
								<a href="<?= base_url('admin/panitia/edit/' . $row['id_panitia']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
								<?= tombol_hapus(base_url('admin/panitia/hapus/' . $row['id_panitia']), 'Hapus data panitia ini beserta akun loginnya?') ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
