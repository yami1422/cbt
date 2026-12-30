<?= $this->extend('layouts/peserta') ?>
<?= $this->section('content') ?>
<h5 class="mb-3">Selamat datang, <?= esc(current_user()['nama'] ?? '') ?> 👋</h5>

<div class="card mb-4">
	<div class="card-header bg-white"><strong><i class="bi bi-pencil-square"></i> Ujian Tersedia</strong></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>Nama Ujian</th><th>Kategori</th><th>Jadwal</th><th>Durasi</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($ujian_aktif)): ?>
						<tr><td colspan="6" class="text-center text-muted py-3">Belum ada ujian yang tersedia untuk Anda saat ini.</td></tr>
					<?php else: foreach ($ujian_aktif as $u): ?>
						<tr>
							<td><?= esc($u['nama_ujian']) ?></td>
							<td><?= esc($u['nama_kategori']) ?></td>
							<td class="small"><?= tgl_indo($u['tanggal_mulai']) ?><br>s/d <?= tgl_indo($u['tanggal_selesai']) ?></td>
							<td><?= (int) $u['durasi_menit'] ?> menit</td>
							<td>
								<?php $badge = $u['status'] === 'selesai' ? 'secondary' : ($u['status'] === 'sedang_mengerjakan' ? 'warning' : 'primary'); ?>
								<span class="badge bg-<?= $badge ?>"><?= esc(str_replace('_', ' ', $u['status'])) ?></span>
							</td>
							<td class="text-end">
								<?php if ($u['status'] === 'selesai'): ?>
									<a href="<?= base_url('peserta/ujian/hasil/' . $u['id_ujian_peserta']) ?>" class="btn btn-sm btn-outline-dark">Lihat Hasil</a>
								<?php elseif ($u['status'] === 'sedang_mengerjakan'): ?>
									<a href="<?= base_url('peserta/ujian/kerjakan/' . $u['id_ujian_peserta']) ?>" class="btn btn-sm btn-warning">Lanjutkan</a>
								<?php else: ?>
									<a href="<?= base_url('peserta/ujian/' . $u['id_ujian_peserta']) ?>" class="btn btn-sm btn-primary">Kerjakan</a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card">
	<div class="card-header bg-white"><strong><i class="bi bi-clock-history"></i> Riwayat Hasil Ujian</strong></div>
	<div class="card-body p-0">
		<div class="table-responsive">
			<table class="table table-hover mb-0 align-middle">
				<thead><tr><th>Ujian</th><th>Kategori</th><th>Nilai</th><th>Keterangan</th><th class="text-end">Aksi</th></tr></thead>
				<tbody>
					<?php if (empty($riwayat)): ?>
						<tr><td colspan="5" class="text-center text-muted py-3">Belum ada riwayat.</td></tr>
					<?php else: foreach ($riwayat as $r): ?>
						<tr>
							<td><?= esc($r['nama_ujian']) ?></td>
							<td><?= esc($r['nama_kategori']) ?></td>
							<td><strong><?= esc($r['nilai_akhir']) ?></strong></td>
							<td><span class="badge bg-<?= $r['keterangan'] === 'lulus' ? 'success' : 'danger' ?>"><?= $r['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS' ?></span></td>
							<td class="text-end"><a href="<?= base_url('peserta/ujian/hasil/' . $r['id_ujian_peserta']) ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-printer"></i> Lihat / Cetak</a></td>
						</tr>
					<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
<?= $this->endSection() ?>
