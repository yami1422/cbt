<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-stat">
	<div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
		<form class="d-flex gap-2" method="get">
			<input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama ujian..." value="<?= esc($keyword) ?>">
			<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
		</form>
		<a href="<?= base_url('admin/ujian/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Buat Jadwal Ujian</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>Nama Ujian</th><th>Kategori</th><th>Mulai</th><th>Selesai</th><th>Panitia</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="8" class="text-center text-muted py-3">Belum ada jadwal ujian.</td></tr>
					<?php else: foreach ($list as $i => $row): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td><?= esc($row['nama_ujian']) ?></td>
							<td><?= esc($row['nama_kategori']) ?></td>
							<td><?= tgl_indo($row['tanggal_mulai']) ?></td>
							<td><?= tgl_indo($row['tanggal_selesai']) ?></td>
							<td><?= esc($row['nama_panitia'] ?? '-') ?></td>
							<td><span class="badge bg-<?= badge_status_ujian($row['status']) ?> text-uppercase"><?= esc($row['status']) ?></span></td>
							<td class="text-end text-nowrap">
								<a href="<?= base_url('admin/ujian/peserta/' . $row['id_ujian']) ?>" class="btn btn-sm btn-outline-dark" title="Kelola peserta & token"><i class="bi bi-people"></i></a>
								<a href="<?= base_url('admin/ujian/edit/' . $row['id_ujian']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
								<?= tombol_hapus(base_url('admin/ujian/hapus/' . $row['id_ujian']), 'Hapus jadwal ujian ini beserta peserta & hasilnya?') ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
