<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= esc($title) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
	<style>
		body { min-height:100vh; display:flex; align-items:center; justify-content:center;
			background:linear-gradient(135deg,#1f2937,#3b82f6); font-family:'Segoe UI',Arial,sans-serif; }
		.login-card { max-width:400px; width:100%; border:none; border-radius:14px; box-shadow:0 10px 30px rgba(0,0,0,.25); }
		.login-header { text-align:center; padding-top:30px; }
		.login-header i { font-size:42px; color:#3b82f6; }
	</style>
</head>
<body>
	<div class="card login-card">
		<div class="login-header">
			<i class="bi bi-mortarboard-fill"></i>
			<h4 class="mt-2 mb-0">Sistem CBT</h4>
			<p class="text-muted small">Computer Based Test</p>
		</div>
		<div class="card-body px-4 pb-4">
			<?php if ($msg = session()->getFlashdata('error')): ?>
				<div class="alert alert-danger py-2 small"><?= $msg ?></div>
			<?php endif; ?>

			<form method="post" action="<?= base_url('login') ?>">
				<?= csrf_field() ?>
				<div class="mb-3">
					<label class="form-label small">Username / NIP</label>
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-person-fill"></i></span>
						<input type="text" name="username" class="form-control" placeholder="Masukkan username" value="<?= old('username') ?>" required autofocus autocomplete="username">
					</div>
				</div>
				<div class="mb-3">
					<label class="form-label small">Password</label>
					<div class="input-group">
						<span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
						<input type="password" name="password" class="form-control" placeholder="Masukkan password" required autocomplete="current-password">
					</div>
				</div>
				<button type="submit" class="btn btn-primary w-100 mt-2"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
			</form>
			<p class="text-center text-muted small mt-3 mb-0">Login untuk Administrator, Panitia, maupun Peserta (Pegawai)</p>
		</div>
	</div>
</body>
</html>
