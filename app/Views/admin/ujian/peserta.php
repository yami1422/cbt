<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="mb-3"><a href="<?= base_url('admin/ujian') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a></div>

<div class="card card-stat mb-4">
	<div class="card-header bg-white">
		<strong>Ujian: <?= esc($ujian['nama_ujian']) ?></strong>
		<span class="badge bg-<?= badge_status_ujian($ujian['status']) ?> text-uppercase ms-2"><?= esc($ujian['status']) ?></span>
		<div class="small text-muted"><?= tgl_indo($ujian['tanggal_mulai']) ?> s/d <?= tgl_indo($ujian['tanggal_selesai']) ?></div>
	</div>
	<div class="card-body">
		<form method="post" action="<?= base_url('admin/ujian/tambah-peserta/' . $ujian['id_ujian']) ?>">
			<?= csrf_field() ?>
			<label class="form-label">Tambahkan Peserta (Pegawai)</label>
			<div class="row g-2">
				<div class="col-md-9">
					<select name="id_pegawai[]" class="form-select" multiple size="6">
						<?php foreach ($pegawai_belum as $p): ?>
							<option value="<?= $p['id_pegawai'] ?>"><?= esc($p['nama_pegawai']) ?> (<?= esc($p['nip']) ?>)</option>
						<?php endforeach; ?>
					</select>
					<small class="text-muted">Tahan Ctrl/Cmd lalu klik untuk memilih lebih dari satu pegawai.</small>
				</div>
				<div class="col-md-3 d-flex align-items-start">
					<button type="submit" class="btn btn-primary w-100"><i class="bi bi-person-plus"></i> Tambahkan</button>
				</div>
			</div>
		</form>
	</div>
</div>

<div class="card card-stat">
	<div class="card-header bg-white"><strong>Peserta Terdaftar (<?= count($peserta_terdaftar) ?>)</strong></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>#</th><th>NIP</th><th>Nama</th><th>Token Ujian</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($peserta_terdaftar)): ?>
						<tr><td colspan="6" class="text-center text-muted py-3">Belum ada peserta terdaftar.</td></tr>
					<?php else: foreach ($peserta_terdaftar as $i => $p): ?>
						<tr>
							<td><?= $i + 1 ?></td>
							<td><?= esc($p['nip']) ?></td>
							<td><?= esc($p['nama_pegawai']) ?></td>
							<td><code class="fs-6"><?= esc($p['token']) ?></code></td>
							<td>
								<?php $badge = $p['status'] === 'selesai' ? 'secondary' : ($p['status'] === 'sedang_mengerjakan' ? 'warning' : 'light text-dark border'); ?>
								<span class="badge bg-<?= $badge ?>"><?= esc(str_replace('_', ' ', $p['status'])) ?></span>
							</td>
							<td class="text-end">
								<?php if ($p['status'] === 'selesai'): ?>
									<a href="<?= base_url('admin/hasil/detail/' . $p['id_ujian_peserta']) ?>" class="btn btn-sm btn-outline-dark" title="Lihat hasil"><i class="bi bi-eye"></i></a>
								<?php endif; ?>
								<?= tombol_hapus(base_url('admin/ujian/hapus-peserta/' . $p['id_ujian_peserta'] . '/' . $ujian['id_ujian']), 'Hapus peserta ini dari ujian (termasuk hasilnya)?') ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
