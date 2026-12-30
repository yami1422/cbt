<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-4">
	<?php foreach ([
		['Total Pegawai',  $total_pegawai,  'bi-people-fill',        'text-primary'],
		['Total Panitia',  $total_panitia,  'bi-person-badge-fill',  'text-success'],
		['Kategori Tes',   $total_kategori, 'bi-tags-fill',          'text-warning'],
		['Jadwal Ujian',   $total_ujian,    'bi-calendar-event-fill','text-danger'],
	] as [$label, $nilai, $icon, $warna]): ?>
	<div class="col-md-3">
		<div class="card card-stat p-3">
			<div class="d-flex justify-content-between align-items-center">
				<div><div class="text-muted small"><?= $label ?></div><h3 class="mb-0"><?= (int) $nilai ?></h3></div>
				<i class="bi <?= $icon ?> fs-1 <?= $warna ?>"></i>
			</div>
		</div>
	</div>
	<?php endforeach; ?>
</div>

<div class="card card-stat">
	<div class="card-header bg-white"><strong>Jadwal Ujian Terbaru</strong></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0">
				<thead><tr><th>Nama Ujian</th><th>Kategori</th><th>Tanggal Mulai</th><th>Tanggal Selesai</th><th>Status</th></tr></thead>
				<tbody>
					<?php if (empty($ujian_terbaru)): ?>
						<tr><td colspan="5" class="text-center text-muted py-3">Belum ada jadwal ujian.</td></tr>
					<?php else: foreach ($ujian_terbaru as $u): ?>
						<tr>
							<td><?= esc($u['nama_ujian']) ?></td>
							<td><?= esc($u['nama_kategori']) ?></td>
							<td><?= tgl_indo($u['tanggal_mulai']) ?></td>
							<td><?= tgl_indo($u['tanggal_selesai']) ?></td>
							<td><span class="badge bg-<?= badge_status_ujian($u['status']) ?> text-uppercase"><?= esc($u['status']) ?></span></td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
