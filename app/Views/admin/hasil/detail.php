<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<style>
@media print {
	.sidebar, .topbar, .no-print { display: none !important; }
	.main-content { margin-left: 0 !important; padding: 0 !important; }
	body { background: #fff !important; }
	.print-only { display: block !important; }
}
.print-only { display: none; }
.signature-line { border-top: 1px solid #333; width: 180px; margin: 55px auto 4px; }
</style>

<div class="mb-3 no-print d-flex justify-content-between align-items-center flex-wrap gap-2">
	<a href="<?= base_url('admin/hasil') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali</a>
	<button type="button" onclick="window.print()" class="btn btn-sm btn-primary"><i class="bi bi-printer"></i> Cetak Hasil</button>
</div>

<div id="printArea">
	<div class="print-only text-center mb-4">
		<h4 class="mb-0 text-uppercase">Sistem Computer Based Test</h4>
		<p class="text-muted mb-2">Hasil Ujian Peserta</p>
		<hr>
	</div>

	<div class="row g-3 mb-4">
		<div class="col-md-4">
			<div class="card card-stat p-3 text-center">
				<div class="text-muted small">Nilai Akhir</div>
				<h2 class="mb-0"><?= esc($hasil['nilai_akhir'] ?? 0) ?></h2>
				<?php if ($hasil): ?>
					<span class="badge bg-<?= $hasil['keterangan'] === 'lulus' ? 'success' : 'danger' ?> mt-2"><?= $hasil['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS' ?></span>
				<?php else: ?>
					<span class="badge bg-secondary mt-2">Belum ada hasil</span>
				<?php endif; ?>
			</div>
		</div>
		<div class="col-md-8">
			<div class="card card-stat p-3">
				<table class="table table-borderless mb-0 small">
					<tr><td class="text-muted" width="170">Nama Peserta</td><td>: <?= esc($peserta['nama_pegawai'] ?? '-') ?></td></tr>
					<tr><td class="text-muted">NIP</td><td>: <?= esc($peserta['nip'] ?? '-') ?></td></tr>
					<tr><td class="text-muted">Jabatan / Unit Kerja</td><td>: <?= esc($peserta['jabatan'] ?? '-') ?> / <?= esc($peserta['unit_kerja'] ?? '-') ?></td></tr>
					<tr><td class="text-muted">Nama Ujian</td><td>: <?= esc($peserta['nama_ujian']) ?></td></tr>
					<tr><td class="text-muted">Kategori</td><td>: <?= esc($peserta['nama_kategori']) ?></td></tr>
					<tr><td class="text-muted">Waktu Mulai</td><td>: <?= tgl_indo($peserta['waktu_mulai']) ?></td></tr>
					<tr><td class="text-muted">Waktu Selesai</td><td>: <?= tgl_indo($peserta['waktu_selesai']) ?></td></tr>
					<tr><td class="text-muted">Durasi Pengerjaan</td><td>: <?= esc($hasil['durasi_pengerjaan'] ?? '-') ?></td></tr>
				</table>
			</div>
		</div>
	</div>

	<div class="card card-stat">
		<div class="card-header bg-white"><strong>Rincian Jawaban</strong></div>
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-hover mb-0 align-middle">
					<thead><tr><th>#</th><th>Jawaban Peserta</th><th>Kunci Jawaban</th><th>Status</th><th>Bobot</th></tr></thead>
					<tbody>
						<?php foreach ($jawaban as $i => $j): ?>
							<tr>
								<td><?= $i + 1 ?></td>
								<td><?= $j['jawaban_peserta'] ? esc($j['jawaban_peserta']) : '<span class="text-muted">Kosong</span>' ?></td>
								<td><?= esc($j['kunci_jawaban']) ?></td>
								<td>
									<?php if (empty($j['jawaban_peserta'])): ?><span class="badge bg-secondary">Kosong</span>
									<?php elseif ($j['jawaban_peserta'] === $j['kunci_jawaban']): ?><span class="badge bg-success">Benar</span>
									<?php else: ?><span class="badge bg-danger">Salah</span><?php endif; ?>
								</td>
								<td><?= (int) $j['bobot_nilai'] ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
		<div class="card-footer bg-white small text-muted">Huruf jawaban merujuk pada urutan pilihan asli di bank soal (bukan urutan acak yang tampil di layar peserta).</div>
	</div>

	<div class="print-only row mt-5">
		<div class="col-5 text-center">
			<p class="mb-0 small"><?= tgl_indo($peserta['waktu_selesai'] ?: date('Y-m-d'), false) ?></p>
			<p class="mb-0">Peserta Ujian,</p>
			<div class="signature-line"></div>
			<p class="mb-0 fw-bold"><?= esc($peserta['nama_pegawai'] ?? '-') ?></p>
			<p class="mb-0 small text-muted">NIP. <?= esc($peserta['nip'] ?? '-') ?></p>
		</div>
		<div class="col-2"></div>
		<div class="col-5 text-center">
			<p class="mb-0 small">&nbsp;</p>
			<p class="mb-0">Panitia Ujian,</p>
			<div class="signature-line"></div>
			<p class="mb-0">( ..................................... )</p>
			<p class="mb-0 small text-muted">NIP. .....................................</p>
		</div>
	</div>
	<p class="small text-muted mt-3 print-only">Dicetak pada: <?= date('d-m-Y H:i:s') ?> &mdash; dokumen ini dihasilkan otomatis oleh Sistem CBT.</p>
</div>
<?= $this->endSection() ?>
