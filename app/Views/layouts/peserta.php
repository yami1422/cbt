<?php $user = current_user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= esc($title ?? 'Sistem CBT') ?> - Sistem CBT</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
	<style>
		body { background:#eef1f5; font-family:'Segoe UI',Arial,sans-serif; }
		.navbar-cbt { background:#1f2937; }
		.navbar-cbt .navbar-brand, .navbar-cbt .nav-link { color:#fff !important; }
	</style>
	<?= $this->renderSection('head') ?>
</head>
<body>
<nav class="navbar navbar-cbt navbar-expand-lg px-3">
	<a class="navbar-brand" href="<?= base_url('peserta') ?>"><i class="bi bi-mortarboard-fill"></i> Sistem CBT - Peserta</a>
	<div class="ms-auto d-flex align-items-center gap-3">
		<span class="text-white small"><?= esc($user['nama'] ?? '') ?></span>
		<a href="<?= base_url('logout') ?>" class="nav-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
	</div>
</nav>
<div class="container py-4">
	<?php if ($msg = session()->getFlashdata('success')): ?>
		<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
	<?php endif; ?>
	<?php if ($msg = session()->getFlashdata('error')): ?>
		<div class="alert alert-danger alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
	<?php endif; ?>

	<?= $this->renderSection('content') ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
