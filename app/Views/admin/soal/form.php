<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $edit = $soal !== null; ?>
<div class="card card-stat">
	<div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
	<div class="card-body">
		<form method="post" enctype="multipart/form-data" action="<?= base_url($edit ? 'admin/soal/update/' . $soal['id_soal'] : 'admin/soal/simpan') ?>">
			<?= csrf_field() ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label">Kategori Tes</label>
					<?php $kat = old('id_kategori', $soal['id_kategori'] ?? ($_GET['kategori'] ?? '')); ?>
					<select name="id_kategori" class="form-select" required>
						<option value="">-- Pilih Kategori --</option>
						<?php foreach ($kategori_list as $k): ?>
							<option value="<?= $k['id_kategori'] ?>" <?= (string) $kat === (string) $k['id_kategori'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-md-3">
					<label class="form-label">Bobot Nilai</label>
					<input type="number" name="bobot_nilai" class="form-control" value="<?= old('bobot_nilai', $soal['bobot_nilai'] ?? 5) ?>" min="1">
				</div>
				<div class="col-md-3">
					<label class="form-label">Level Soal</label>
					<?php $lv = old('level_soal', $soal['level_soal'] ?? 'sedang'); ?>
					<select name="level_soal" class="form-select">
						<?php foreach (['mudah', 'sedang', 'sulit'] as $l): ?>
							<option value="<?= $l ?>" <?= $lv === $l ? 'selected' : '' ?>><?= ucfirst($l) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
				<div class="col-12">
					<label class="form-label">Pertanyaan</label>
					<textarea name="pertanyaan" class="form-control" rows="3" required><?= old('pertanyaan', $soal['pertanyaan'] ?? '') ?></textarea>
				</div>
				<div class="col-12">
					<label class="form-label">Gambar Pendukung (opsional, JPG/PNG/GIF maks. 2 MB)</label>
					<input type="file" name="gambar" class="form-control" accept="image/png,image/jpeg,image/gif">
					<?php if (! empty($soal['gambar'])): ?>
						<div class="mt-2">
							<img src="<?= base_url('uploads/soal/' . $soal['gambar']) ?>" style="max-height:120px" class="rounded border">
							<div class="form-check mt-1">
								<input type="checkbox" name="hapus_gambar" value="1" class="form-check-input" id="hapus_gambar">
								<label class="form-check-label small" for="hapus_gambar">Hapus gambar ini</label>
							</div>
						</div>
					<?php endif; ?>
				</div>
				<?php foreach (['a', 'b', 'c', 'd', 'e'] as $huruf): ?>
					<div class="col-md-6">
						<label class="form-label">Pilihan <?= strtoupper($huruf) ?><?= $huruf === 'e' ? ' (opsional)' : '' ?></label>
						<input type="text" name="pilihan_<?= $huruf ?>" class="form-control" value="<?= old('pilihan_' . $huruf, $soal['pilihan_' . $huruf] ?? '') ?>" <?= $huruf !== 'e' ? 'required' : '' ?>>
					</div>
				<?php endforeach; ?>
				<div class="col-md-6">
					<label class="form-label">Kunci Jawaban</label>
					<?php $kunci = old('kunci_jawaban', $soal['kunci_jawaban'] ?? 'A'); ?>
					<select name="kunci_jawaban" class="form-select" required>
						<?php foreach (['A', 'B', 'C', 'D', 'E'] as $o): ?>
							<option value="<?= $o ?>" <?= $kunci === $o ? 'selected' : '' ?>><?= $o ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
				<a href="<?= base_url('admin/soal') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		</form>
	</div>
</div>
<?= $this->endSection() ?>
