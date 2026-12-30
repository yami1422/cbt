<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $edit = $pegawai !== null; ?>
<div class="card card-stat">
	<div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
	<div class="card-body">
		<form method="post" action="<?= base_url($edit ? 'admin/pegawai/update/' . $pegawai['id_pegawai'] : 'admin/pegawai/simpan') ?>">
			<?= csrf_field() ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label">NIP</label>
					<input type="text" name="nip" class="form-control" value="<?= old('nip', $pegawai['nip'] ?? '') ?>" maxlength="30" <?= $edit ? 'readonly' : 'required' ?>>
					<?php if ($edit): ?><small class="text-muted">NIP dipakai sebagai username login dan tidak dapat diubah.</small><?php endif; ?>
				</div>
				<div class="col-md-6">
					<label class="form-label">Nama Pegawai</label>
					<input type="text" name="nama_pegawai" class="form-control" value="<?= old('nama_pegawai', $pegawai['nama_pegawai'] ?? '') ?>" maxlength="100" required>
				</div>
				<div class="col-md-4">
					<label class="form-label">Jenis Kelamin</label>
					<?php $jk = old('jenis_kelamin', $pegawai['jenis_kelamin'] ?? 'L'); ?>
					<select name="jenis_kelamin" class="form-select">
						<option value="L" <?= $jk === 'L' ? 'selected' : '' ?>>Laki-laki</option>
						<option value="P" <?= $jk === 'P' ? 'selected' : '' ?>>Perempuan</option>
					</select>
				</div>
				<div class="col-md-4">
					<label class="form-label">Jabatan</label>
					<input type="text" name="jabatan" class="form-control" value="<?= old('jabatan', $pegawai['jabatan'] ?? '') ?>">
				</div>
				<div class="col-md-4">
					<label class="form-label">Unit Kerja</label>
					<input type="text" name="unit_kerja" class="form-control" value="<?= old('unit_kerja', $pegawai['unit_kerja'] ?? '') ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">Email</label>
					<input type="email" name="email" class="form-control" value="<?= old('email', $pegawai['email'] ?? '') ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">No. HP</label>
					<input type="text" name="no_hp" class="form-control" value="<?= old('no_hp', $pegawai['no_hp'] ?? '') ?>">
				</div>
				<div class="col-12">
					<label class="form-label">Alamat</label>
					<textarea name="alamat" class="form-control" rows="2"><?= old('alamat', $pegawai['alamat'] ?? '') ?></textarea>
				</div>

				<div class="col-12">
					<hr>
					<?php if (! $edit): ?>
						<div class="form-check mb-2">
							<input type="checkbox" name="buat_akun" value="1" class="form-check-input" id="toggleAkun" <?= (old('nama_pegawai') === null || old('buat_akun')) ? 'checked' : '' ?>>
							<label class="form-check-label" for="toggleAkun">Buat akun login peserta otomatis (username = NIP)</label>
						</div>
					<?php else: ?>
						<div class="form-check mb-2">
							<input type="checkbox" name="reset_password" value="1" class="form-check-input" id="toggleAkun" <?= old('reset_password') ? 'checked' : '' ?>>
							<label class="form-check-label" for="toggleAkun">Reset password akun peserta ini</label>
						</div>
					<?php endif; ?>

					<div id="opsiPassword" class="ms-4 p-3 bg-light rounded border">
						<label class="form-label small text-muted mb-2"><?= $edit ? 'Password Baru' : 'Password Akun' ?></label>
						<?php $opsi = old('password_option', 'default'); ?>
						<div class="form-check">
							<input type="radio" name="password_option" value="default" id="pw_default" class="form-check-input" <?= $opsi !== 'custom' ? 'checked' : '' ?>>
							<label class="form-check-label" for="pw_default"><?= $edit ? 'Kembalikan ke' : 'Gunakan' ?> password default (<code>password123</code>)</label>
						</div>
						<div class="form-check mb-2">
							<input type="radio" name="password_option" value="custom" id="pw_custom" class="form-check-input" <?= $opsi === 'custom' ? 'checked' : '' ?>>
							<label class="form-check-label" for="pw_custom">Tentukan password <?= $edit ? 'baru ' : '' ?>sendiri</label>
						</div>
						<div id="customPasswordField" class="d-none">
							<input type="text" name="custom_password" id="custom_password" class="form-control form-control-sm" placeholder="Minimal 6 karakter" minlength="6" value="<?= old('custom_password') ?>" autocomplete="off">
							<small class="text-muted">Password disimpan terenkripsi. Catat untuk diberikan kepada yang bersangkutan.</small>
						</div>
					</div>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
				<a href="<?= base_url('admin/pegawai') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		</form>
	</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function refreshOpsiPassword() {
	const aktif = document.getElementById('toggleAkun').checked;
	document.getElementById('opsiPassword').classList.toggle('d-none', !aktif);
	const custom = aktif && document.getElementById('pw_custom').checked;
	document.getElementById('customPasswordField').classList.toggle('d-none', !custom);
	document.getElementById('custom_password').required = custom;
}
['toggleAkun', 'pw_default', 'pw_custom'].forEach(id => document.getElementById(id).addEventListener('change', refreshOpsiPassword));
refreshOpsiPassword();
</script>
<?= $this->endSection() ?>
