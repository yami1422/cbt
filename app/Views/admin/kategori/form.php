<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $edit = $kategori !== null; $sudahKirim = old('nama_kategori') !== null; ?>
<div class="card card-stat">
	<div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
	<div class="card-body">
		<form method="post" action="<?= base_url($edit ? 'admin/kategori/update/' . $kategori['id_kategori'] : 'admin/kategori/simpan') ?>">
			<?= csrf_field() ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label">Nama Kategori</label>
					<input type="text" name="nama_kategori" class="form-control" value="<?= old('nama_kategori', $kategori['nama_kategori'] ?? '') ?>" required>
				</div>
				<div class="col-md-6">
					<label class="form-label">Status</label>
					<?php $st = old('status', $kategori['status'] ?? 'aktif'); ?>
					<select name="status" class="form-select">
						<option value="aktif" <?= $st === 'aktif' ? 'selected' : '' ?>>Aktif</option>
						<option value="nonaktif" <?= $st === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
					</select>
				</div>
				<div class="col-12">
					<label class="form-label">Deskripsi</label>
					<textarea name="deskripsi" class="form-control" rows="2"><?= old('deskripsi', $kategori['deskripsi'] ?? '') ?></textarea>
				</div>
				<div class="col-md-4">
					<label class="form-label">Durasi (menit)</label>
					<input type="number" name="durasi_menit" class="form-control" value="<?= old('durasi_menit', $kategori['durasi_menit'] ?? 60) ?>" min="1" required>
				</div>
				<div class="col-md-4">
					<label class="form-label">Jumlah Soal Ditampilkan</label>
					<input type="number" name="jumlah_soal_tampil" class="form-control" value="<?= old('jumlah_soal_tampil', $kategori['jumlah_soal_tampil'] ?? 20) ?>" min="1" required>
				</div>
				<div class="col-md-4">
					<label class="form-label">Passing Grade (0-100)</label>
					<input type="number" name="passing_grade" class="form-control" value="<?= old('passing_grade', $kategori['passing_grade'] ?? 60) ?>" min="0" max="100" required>
				</div>
				<div class="col-md-6">
					<div class="form-check">
						<input type="checkbox" name="acak_soal" value="1" class="form-check-input" id="acak_soal"
							<?= $sudahKirim ? (old('acak_soal') ? 'checked' : '') : (($kategori['acak_soal'] ?? 1) ? 'checked' : '') ?>>
						<label class="form-check-label" for="acak_soal">Acak pemilihan &amp; urutan soal</label>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-check">
						<input type="checkbox" name="acak_jawaban" value="1" class="form-check-input" id="acak_jawaban"
							<?= $sudahKirim ? (old('acak_jawaban') ? 'checked' : '') : (($kategori['acak_jawaban'] ?? 1) ? 'checked' : '') ?>>
						<label class="form-check-label" for="acak_jawaban">Acak urutan pilihan jawaban (A-E)</label>
					</div>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
				<a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		</form>
	</div>
</div>
<?= $this->endSection() ?>
