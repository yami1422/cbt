<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-stat">
	<div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
		<form class="d-flex gap-2" method="get">
			<input type="text" name="q" class="form-control form-control-sm" placeholder="Cari kategori..." value="<?= esc($keyword) ?>">
			<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
		</form>
		<a href="<?= base_url('admin/kategori/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>Nama Kategori</th><th>Durasi</th><th>Jml Soal Tampil</th><th>Passing Grade</th><th>Acak</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="8" class="text-center text-muted py-3">Belum ada kategori tes.</td></tr>
					<?php else: foreach ($list as $i => $row): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td><?= esc($row['nama_kategori']) ?></td>
							<td><?= (int) $row['durasi_menit'] ?> menit</td>
							<td><?= (int) $row['jumlah_soal_tampil'] ?> soal</td>
							<td><?= (int) $row['passing_grade'] ?></td>
							<td class="small text-muted">
								<?= $row['acak_soal'] ? 'Soal' : '' ?><?= ($row['acak_soal'] && $row['acak_jawaban']) ? ' + ' : '' ?><?= $row['acak_jawaban'] ? 'Pilihan' : '' ?>
								<?= (! $row['acak_soal'] && ! $row['acak_jawaban']) ? '-' : '' ?>
							</td>
							<td><span class="badge bg-<?= $row['status'] === 'aktif' ? 'success' : 'secondary' ?>"><?= esc($row['status']) ?></span></td>
							<td class="text-end">
								<a href="<?= base_url('admin/soal?kategori=' . $row['id_kategori']) ?>" class="btn btn-sm btn-outline-dark" title="Lihat soal"><i class="bi bi-patch-question"></i></a>
								<a href="<?= base_url('admin/kategori/edit/' . $row['id_kategori']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
								<?= tombol_hapus(base_url('admin/kategori/hapus/' . $row['id_kategori']), 'Hapus kategori ini beserta seluruh soalnya?') ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
