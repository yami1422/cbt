<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $edit = $panitia !== null; ?>
<div class="card card-stat">
	<div class="card-header bg-white"><strong><?= esc($title) ?></strong></div>
	<div class="card-body">
		<form method="post" action="<?= base_url($edit ? 'admin/panitia/update/' . $panitia['id_panitia'] : 'admin/panitia/simpan') ?>">
			<?= csrf_field() ?>
			<div class="row g-3">
				<div class="col-md-6">
					<label class="form-label">Nama Panitia</label>
					<input type="text" name="nama_panitia" class="form-control" value="<?= old('nama_panitia', $panitia['nama_panitia'] ?? '') ?>" required>
				</div>
				<div class="col-md-6">
					<label class="form-label">NIP</label>
					<input type="text" name="nip" class="form-control" value="<?= old('nip', $panitia['nip'] ?? '') ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">Jabatan</label>
					<input type="text" name="jabatan" class="form-control" value="<?= old('jabatan', $panitia['jabatan'] ?? '') ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">No. HP</label>
					<input type="text" name="no_hp" class="form-control" value="<?= old('no_hp', $panitia['no_hp'] ?? '') ?>">
				</div>
				<div class="col-md-6">
					<label class="form-label">Email</label>
					<input type="email" name="email" class="form-control" value="<?= old('email', $panitia['email'] ?? '') ?>">
				</div>
				<?php if (! $edit): ?>
				<div class="col-md-6">
					<label class="form-label">Username Login</label>
					<input type="text" name="username" class="form-control" value="<?= old('username') ?>" required autocomplete="off">
				</div>
				<?php endif; ?>

				<div class="col-12">
					<hr>
					<?php if ($edit): ?>
						<div class="form-check mb-2">
							<input type="checkbox" name="reset_password" value="1" class="form-check-input" id="toggleAkun" <?= old('reset_password') ? 'checked' : '' ?>>
							<label class="form-check-label" for="toggleAkun">Reset password akun panitia ini</label>
						</div>
					<?php else: ?>
						<input type="hidden" id="toggleAkun" value="1">
					<?php endif; ?>

					<div id="opsiPassword" class="<?= $edit ? 'ms-4 ' : '' ?>p-3 bg-light rounded border">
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
						</div>
					</div>
				</div>
			</div>
			<div class="mt-4">
				<button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
				<a href="<?= base_url('admin/panitia') ?>" class="btn btn-outline-secondary">Batal</a>
			</div>
		</form>
	</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const toggle = document.getElementById('toggleAkun');
function refreshOpsiPassword() {
	const aktif = toggle.type === 'checkbox' ? toggle.checked : true;
	document.getElementById('opsiPassword').classList.toggle('d-none', !aktif);
	const custom = aktif && document.getElementById('pw_custom').checked;
	document.getElementById('customPasswordField').classList.toggle('d-none', !custom);
	document.getElementById('custom_password').required = custom;
}
[toggle, document.getElementById('pw_default'), document.getElementById('pw_custom')].forEach(el => el.addEventListener('change', refreshOpsiPassword));
refreshOpsiPassword();
</script>
<?= $this->endSection() ?>
