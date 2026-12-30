<?= $this->extend('layouts/peserta') ?>

<?= $this->section('head') ?>
<style>
@media print {
	.navbar-cbt, .no-print { display: none !important; }
	body { background: #fff !important; }
	.container { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
	.print-sheet { box-shadow: none !important; border: 1px solid #333 !important; }
	.print-only { display: block !important; }
}
.print-only { display: none; }
.signature-line { border-top: 1px solid #333; width: 200px; margin: 60px auto 4px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $nama = $peserta['nama_pegawai'] ?? (current_user()['nama'] ?? '-'); ?>
<div class="row justify-content-center">
	<div class="col-md-6">
		<div class="card shadow-sm print-sheet">
			<div class="card-body p-4 text-center">
				<div class="print-only mb-3">
					<h5 class="mb-0 text-uppercase">Sistem Computer Based Test</h5>
					<p class="small text-muted mb-2">Bukti Hasil Ujian</p>
					<hr>
				</div>

				<i class="bi bi-patch-check-fill fs-1 text-<?= ($hasil['keterangan'] ?? '') === 'lulus' ? 'success' : 'danger' ?> no-print"></i>
				<h5 class="mt-2">Ujian Selesai</h5>
				<p class="text-muted small mb-1"><?= esc($nama) ?> &bull; NIP: <?= esc($peserta['nip'] ?? '-') ?></p>
				<p class="text-muted small mb-4"><?= esc($peserta['nama_ujian']) ?> &mdash; <?= esc($peserta['nama_kategori']) ?></p>

				<?php if ($hasil): ?>
					<h1 class="display-4 fw-bold mb-0"><?= esc($hasil['nilai_akhir']) ?></h1>
					<span class="badge bg-<?= $hasil['keterangan'] === 'lulus' ? 'success' : 'danger' ?> fs-6 mb-3"><?= $hasil['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS' ?></span>

					<div class="row text-center mt-3">
						<div class="col-4"><div class="fw-bold text-success fs-4"><?= (int) $hasil['jumlah_benar'] ?></div><div class="text-muted small">Benar</div></div>
						<div class="col-4"><div class="fw-bold text-danger fs-4"><?= (int) $hasil['jumlah_salah'] ?></div><div class="text-muted small">Salah</div></div>
						<div class="col-4"><div class="fw-bold text-secondary fs-4"><?= (int) $hasil['jumlah_kosong'] ?></div><div class="text-muted small">Kosong</div></div>
					</div>
					<p class="text-muted small mt-3">Durasi pengerjaan: <?= esc($hasil['durasi_pengerjaan']) ?></p>

					<table class="table table-sm table-borderless text-start mt-3 mb-0 print-only">
						<tbody>
							<tr><td width="150" class="text-muted">Nama Peserta</td><td>: <?= esc($nama) ?></td></tr>
							<tr><td class="text-muted">NIP</td><td>: <?= esc($peserta['nip'] ?? '-') ?></td></tr>
							<tr><td class="text-muted">Jabatan</td><td>: <?= esc($peserta['jabatan'] ?? '-') ?></td></tr>
							<tr><td class="text-muted">Unit Kerja</td><td>: <?= esc($peserta['unit_kerja'] ?? '-') ?></td></tr>
							<tr><td class="text-muted">Nama Ujian</td><td>: <?= esc($peserta['nama_ujian']) ?></td></tr>
							<tr><td class="text-muted">Kategori</td><td>: <?= esc($peserta['nama_kategori']) ?></td></tr>
							<tr><td class="text-muted">Waktu Selesai</td><td>: <?= tgl_indo($peserta['waktu_selesai']) ?></td></tr>
							<tr><td class="text-muted">Nilai Akhir</td><td>: <strong><?= esc($hasil['nilai_akhir']) ?></strong> (<?= $hasil['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS' ?>)</td></tr>
						</tbody>
					</table>

					<div class="print-only row mt-4">
						<div class="col-6 offset-3 text-center">
							<p class="mb-0 small"><?= tgl_indo($peserta['waktu_selesai'] ?: date('Y-m-d'), false) ?></p>
							<p class="mb-0 small">Peserta Ujian,</p>
							<div class="signature-line"></div>
							<p class="mb-0 small fw-bold"><?= esc($nama) ?></p>
							<p class="mb-0 small text-muted">NIP. <?= esc($peserta['nip'] ?? '-') ?></p>
						</div>
					</div>
					<p class="small text-muted mt-4 mb-0 print-only">Dicetak pada: <?= date('d-m-Y H:i:s') ?> &mdash; dokumen ini dihasilkan otomatis oleh sistem.</p>
				<?php else: ?>
					<p class="text-muted">Nilai sedang diproses. Silakan hubungi panitia jika tidak muncul dalam beberapa saat.</p>
				<?php endif; ?>

				<div class="no-print mt-4 d-flex gap-2">
					<?php if ($hasil): ?>
						<button type="button" onclick="window.print()" class="btn btn-outline-primary flex-fill"><i class="bi bi-printer"></i> Cetak Hasil</button>
					<?php endif; ?>
					<a href="<?= base_url('peserta') ?>" class="btn btn-primary flex-fill"><i class="bi bi-house-door"></i> Kembali ke Dashboard</a>
				</div>
			</div>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
