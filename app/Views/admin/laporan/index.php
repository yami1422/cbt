<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $bulanSingkat = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des']; ?>
<style>
@media print {
	.sidebar, .topbar, .no-print { display: none !important; }
	.main-content { margin-left: 0 !important; padding: 0 !important; }
	body { background: #fff !important; }
}
.progress { height: 8px; }
</style>

<div class="card card-stat mb-4 no-print">
	<div class="card-body">
		<form class="row g-2 align-items-end" method="get" id="formFilter">
			<div class="col-auto">
				<label class="form-label small text-muted mb-1">Jenis Laporan</label>
				<select name="jenis" id="selJenis" class="form-select form-select-sm">
					<option value="triwulan" <?= $jenis === 'triwulan' ? 'selected' : '' ?>>Triwulan</option>
					<option value="semester" <?= $jenis === 'semester' ? 'selected' : '' ?>>Semester</option>
					<option value="tahunan" <?= $jenis === 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
				</select>
			</div>
			<div class="col-auto" id="filterTriwulan">
				<label class="form-label small text-muted mb-1">Triwulan</label>
				<select name="triwulan" class="form-select form-select-sm">
					<?php foreach ([1 => 'I (Jan-Mar)', 2 => 'II (Apr-Jun)', 3 => 'III (Jul-Sep)', 4 => 'IV (Okt-Des)'] as $v => $l): ?>
						<option value="<?= $v ?>" <?= $triwulan === $v ? 'selected' : '' ?>>Triwulan <?= $l ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-auto" id="filterSemester">
				<label class="form-label small text-muted mb-1">Semester</label>
				<select name="semester" class="form-select form-select-sm">
					<option value="1" <?= $semester === 1 ? 'selected' : '' ?>>Semester 1 (Jan-Jun)</option>
					<option value="2" <?= $semester === 2 ? 'selected' : '' ?>>Semester 2 (Jul-Des)</option>
				</select>
			</div>
			<div class="col-auto">
				<label class="form-label small text-muted mb-1">Tahun</label>
				<select name="tahun" class="form-select form-select-sm">
					<?php foreach ($tahun_tersedia as $t): ?>
						<option value="<?= $t ?>" <?= (int) $tahun === (int) $t ? 'selected' : '' ?>><?= $t ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<div class="col-auto ms-auto d-flex gap-2">
				<button type="button" onclick="window.print()" class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i> Cetak</button>
				<a href="<?= base_url('admin/laporan/export-excel?' . http_build_query(['jenis' => $jenis, 'tahun' => $tahun, 'triwulan' => $triwulan, 'semester' => $semester])) ?>" class="btn btn-sm btn-success"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
			</div>
		</form>
	</div>
</div>

<div class="mb-3"><h5 class="mb-0"><?= esc($label_periode) ?></h5></div>

<div class="row g-3 mb-4">
	<div class="col-md-3"><div class="card card-stat p-3 text-center"><div class="text-muted small">Total Peserta Ujian</div><h3 class="mb-0"><?= (int) $summary['total_peserta'] ?></h3></div></div>
	<div class="col-md-3"><div class="card card-stat p-3 text-center"><div class="text-muted small">Lulus</div><h3 class="mb-0 text-success"><?= (int) $summary['jumlah_lulus'] ?></h3></div></div>
	<div class="col-md-3"><div class="card card-stat p-3 text-center"><div class="text-muted small">Tidak Lulus</div><h3 class="mb-0 text-danger"><?= (int) $summary['jumlah_tidak_lulus'] ?></h3></div></div>
	<div class="col-md-3"><div class="card card-stat p-3 text-center"><div class="text-muted small">Rata-rata Nilai</div><h3 class="mb-0"><?= esc($summary['rata_rata_nilai']) ?></h3></div></div>
</div>

<div class="card card-stat mb-4">
	<div class="card-header bg-white"><strong>Rekap per Kategori Tes</strong></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>Kategori</th><th>Jumlah Peserta</th><th>Lulus</th><th>Tidak Lulus</th><th>Rata-rata Nilai</th><th style="min-width:160px">Persentase Kelulusan</th></tr></thead>
				<tbody>
					<?php if (empty($rekap_kategori)): ?>
						<tr><td colspan="6" class="text-center text-muted py-3">Belum ada data hasil ujian pada periode ini.</td></tr>
					<?php else: foreach ($rekap_kategori as $r): $persen = $r['total_peserta'] > 0 ? round(($r['jumlah_lulus'] / $r['total_peserta']) * 100) : 0; ?>
						<tr>
							<td><?= esc($r['nama_kategori']) ?></td>
							<td><?= (int) $r['total_peserta'] ?></td>
							<td class="text-success"><?= (int) $r['jumlah_lulus'] ?></td>
							<td class="text-danger"><?= (int) $r['jumlah_tidak_lulus'] ?></td>
							<td><?= esc($r['rata_rata_nilai']) ?></td>
							<td><div class="d-flex align-items-center gap-2"><div class="progress flex-fill"><div class="progress-bar bg-success" style="width:<?= $persen ?>%"></div></div><small class="text-muted"><?= $persen ?>%</small></div></td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card card-stat">
	<div class="card-header bg-white"><strong>Tren Bulanan</strong></div>
	<div class="card-body">
		<?php if (empty($rekap_bulanan)): ?>
			<p class="text-center text-muted py-3 mb-0">Belum ada data pada periode ini.</p>
		<?php else: ?>
			<canvas id="chartBulanan" height="90" class="no-print"></canvas>
			<div class="table-responsive mt-4">
				<table class="table table-sm table-bordered mb-0">
					<thead><tr><th>Bulan</th><th>Jumlah Peserta</th><th>Lulus</th><th>Rata-rata Nilai</th></tr></thead>
					<tbody>
						<?php foreach ($rekap_bulanan as $b): ?>
							<tr><td><?= $bulanSingkat[(int) $b['bulan']] ?? $b['bulan'] ?></td><td><?= (int) $b['total_peserta'] ?></td><td><?= (int) $b['jumlah_lulus'] ?></td><td><?= esc($b['rata_rata_nilai']) ?></td></tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const form = document.getElementById('formFilter');
function aturFilter() {
	const jenis = document.getElementById('selJenis').value;
	document.getElementById('filterTriwulan').style.display = jenis === 'triwulan' ? '' : 'none';
	document.getElementById('filterSemester').style.display = jenis === 'semester' ? '' : 'none';
}
aturFilter();
form.querySelectorAll('select').forEach(s => s.addEventListener('change', () => { aturFilter(); form.submit(); }));

<?php if (! empty($rekap_bulanan)): ?>
const s = document.createElement('script');
s.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js';
s.onload = function () {
	const bulan = <?= json_encode($bulanSingkat) ?>;
	const data = <?= json_encode(array_values($rekap_bulanan)) ?>;
	new Chart(document.getElementById('chartBulanan'), {
		type: 'bar',
		data: {
			labels: data.map(d => bulan[d.bulan] || d.bulan),
			datasets: [
				{ label: 'Jumlah Peserta', data: data.map(d => +d.total_peserta), backgroundColor: '#3b82f6' },
				{ label: 'Lulus', data: data.map(d => +d.jumlah_lulus), backgroundColor: '#198754' }
			]
		},
		options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }, plugins: { legend: { position: 'bottom' } } }
	});
};
document.head.appendChild(s);
<?php endif; ?>
</script>
<?= $this->endSection() ?>
