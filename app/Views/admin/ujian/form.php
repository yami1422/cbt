<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$edit = $ujian !== null;
$val  = static fn (string $f) => old($f, isset($ujian[$f]) ? date('Y-m-d\TH:i', strtotime($ujian[$f])) : '');
?>
<div class="card card-stat">
	<div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
	<div class="card-body">
		<form method="post" action="<?= base_url($edit ? 'admin/ujian/update/' . $ujian['id_ujian'] : 'admin/ujian/simpan') ?>">
			<?= csrf_field() ?>
			<div class="row g-3">
				<div class="col-md-8">
					<label class="form-label">Nama Ujian</label>
					<input type="text" name="nama_ujian" class="form-control" value="<?= old('nama_ujian', $ujian['nama_ujian'] ?? '') ?>" required>
				</div>
				<div class="col-md-4">
					<label class="form-label">Kategori Tes</label>
					<?php $kat = old('id_kategori', $ujian['id_kategori'] ?? ''); ?>
					<select name="id_kategori" class="form-select" required>
						<option value="">-- Pilih Kategori --</option>
						<?php foreach ($kategori_list as $k): ?>
							<option value="<?= $k['id_kategori'] ?>" <?= (string) $kat === (string) $k['id_kategori'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?> (<?= (int) $k['durasi_menit'] ?> menit)</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label">Tanggal &amp; Waktu Mulai</label>
					<input type="datetime-local" name="tanggal_mulai" class="form-control" value="<?= $val('tanggal_mulai') ?>" required>
				</div>
				<div class="col-md-4">
					<label class="form-label">Tanggal &amp; Waktu Selesai</label>
					<input type="datetime-local" name="tanggal_selesai" class="form-control" value="<?= $val('tanggal_selesai') ?>" required>
				</div>
				<div class="col-md-4">
					<label class="form-label">Status</label>
					<?php $st = old('status', $ujian['status'] ?? 'draft'); ?>
					<select name="status" class="form-select">
						<?php foreach (['draft' => 'Draft', 'aktif' => 'Aktif', 'selesai' => 'Selesai'] as $v => $l): ?>
							<option value="<?= $v ?>" <?= $st === $v ? 'selected' : '' ?>><?= $l ?></option>
						<?php endforeach; ?>
					</select>
					<small class="text-muted">Peserta hanya dapat memulai ujian berstatus <strong>Aktif</strong> dalam rentang tanggal di atas. Status berubah otomatis menjadi <strong>Selesai</strong> setelah tanggal selesai terlewati.</small>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
				<a href="<?= base_url('admin/ujian') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		</form>
	</div>
</div>
<?= $this->endSection() ?>
