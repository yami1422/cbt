<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-stat">
	<div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
		<form class="d-flex gap-2" method="get">
			<input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama/NIP/jabatan..." value="<?= esc($keyword) ?>">
			<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
		</form>
		<a href="<?= base_url('admin/pegawai/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pegawai</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>NIP</th><th>Nama</th><th>Jabatan</th><th>Unit Kerja</th><th>Email</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="7" class="text-center text-muted py-3">Belum ada data pegawai.</td></tr>
					<?php else: foreach ($list as $i => $row): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td><?= esc($row['nip']) ?></td>
							<td><?= esc($row['nama_pegawai']) ?></td>
							<td><?= esc($row['jabatan']) ?></td>
							<td><?= esc($row['unit_kerja']) ?></td>
							<td><?= esc($row['email']) ?></td>
							<td class="text-end">
								<a href="<?= base_url('admin/pegawai/edit/' . $row['id_pegawai']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
								<?= tombol_hapus(base_url('admin/pegawai/hapus/' . $row['id_pegawai']), 'Hapus pegawai ini beserta akun & riwayat ujiannya?') ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
