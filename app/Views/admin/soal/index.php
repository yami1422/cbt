<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-stat">
	<div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
		<form class="d-flex gap-2" method="get">
			<select name="kategori" class="form-select form-select-sm" onchange="this.form.submit()">
				<option value="">Semua Kategori</option>
				<?php foreach ($kategori_list as $k): ?>
					<option value="<?= $k['id_kategori'] ?>" <?= (int) $selected_kategori === (int) $k['id_kategori'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
				<?php endforeach; ?>
			</select>
			<input type="text" name="q" class="form-control form-control-sm" placeholder="Cari pertanyaan..." value="<?= esc($keyword) ?>">
			<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
		</form>
		<a href="<?= base_url('admin/soal/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Soal</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>Pertanyaan</th><th>Kategori</th><th>Kunci</th><th>Bobot</th><th>Level</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="7" class="text-center text-muted py-3">Belum ada soal.</td></tr>
					<?php else: foreach ($list as $i => $row): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td style="max-width:420px">
								<?= esc(mb_strimwidth(strip_tags($row['pertanyaan']), 0, 90, '...')) ?>
								<?php if ($row['gambar']): ?><i class="bi bi-image text-muted" title="Ada gambar"></i><?php endif; ?>
							</td>
							<td><?= esc($row['nama_kategori']) ?></td>
							<td><span class="badge bg-info text-dark"><?= esc($row['kunci_jawaban']) ?></span></td>
							<td><?= (int) $row['bobot_nilai'] ?></td>
							<td><?= esc(ucfirst($row['level_soal'])) ?></td>
							<td class="text-end">
								<a href="<?= base_url('admin/soal/edit/' . $row['id_soal']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
								<?= tombol_hapus(base_url('admin/soal/hapus/' . $row['id_soal']), 'Hapus soal ini?') ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
