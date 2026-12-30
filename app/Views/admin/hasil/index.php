<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="card card-stat">
	<div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
		<form class="d-flex gap-2" method="get">
			<select name="ujian" class="form-select form-select-sm" onchange="this.form.submit()">
				<option value="">Semua Ujian</option>
				<?php foreach ($ujian_list as $u): ?>
					<option value="<?= $u['id_ujian'] ?>" <?= (int) $selected_ujian === (int) $u['id_ujian'] ? 'selected' : '' ?>><?= esc($u['nama_ujian']) ?></option>
				<?php endforeach; ?>
			</select>
			<input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama/NIP peserta..." value="<?= esc($keyword) ?>">
			<button class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
		</form>
		<a href="<?= base_url('admin/hasil/export-excel?ujian=' . ($selected_ujian ?: '')) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
	</div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>NIP</th><th>Nama</th><th>Ujian</th><th>Benar</th><th>Salah</th><th>Kosong</th><th>Nilai</th><th>Keterangan</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($list)): ?>
						<tr><td colspan="10" class="text-center text-muted py-3">Belum ada hasil ujian.</td></tr>
					<?php else: foreach ($list as $i => $row): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td><?= esc($row['nip'] ?? '-') ?></td>
							<td><?= esc($row['nama_pegawai'] ?? '-') ?></td>
							<td><?= esc($row['nama_ujian']) ?></td>
							<td><?= (int) $row['jumlah_benar'] ?></td>
							<td><?= (int) $row['jumlah_salah'] ?></td>
							<td><?= (int) $row['jumlah_kosong'] ?></td>
							<td><strong><?= esc($row['nilai_akhir']) ?></strong></td>
							<td><span class="badge bg-<?= $row['keterangan'] === 'lulus' ? 'success' : 'danger' ?>"><?= $row['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS' ?></span></td>
							<td class="text-end"><a href="<?= base_url('admin/hasil/detail/' . $row['id_ujian_peserta']) ?>" class="btn btn-sm btn-outline-dark" title="Detail & cetak"><i class="bi bi-eye"></i></a></td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
