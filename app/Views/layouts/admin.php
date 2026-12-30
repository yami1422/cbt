<?php $uri = uri_string(); $user = current_user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= esc($title ?? 'Sistem CBT') ?> - Sistem CBT</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
	<style>
		body { background:#f4f6f9; font-family:'Segoe UI',Arial,sans-serif; }
		.sidebar { min-height:100vh; background:#1f2937; width:230px; position:fixed; top:0; left:0; overflow-y:auto; z-index:100; }
		.sidebar a { color:#cbd5e1; padding:10px 18px; display:flex; align-items:center; gap:10px; text-decoration:none; font-size:14px; }
		.sidebar a:hover, .sidebar a.active { background:#374151; color:#fff; border-left:3px solid #3b82f6; }
		.sidebar .brand { color:#fff; font-weight:700; padding:18px; border-bottom:1px solid #374151; font-size:17px; }
		.main-content { margin-left:230px; padding:20px 25px; }
		.topbar { background:#fff; padding:12px 20px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,.08); margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; }
		.card-stat { border:none; border-radius:10px; box-shadow:0 1px 3px rgba(0,0,0,.08); }
		.table thead { background:#f1f5f9; }
		@media (max-width: 768px) {
			.sidebar { display:none; }
			.sidebar.show { display:block; }
			.main-content { margin-left:0; }
		}
	</style>
</head>
<body>
<div class="sidebar" id="sidebar">
	<div class="brand"><i class="bi bi-mortarboard-fill"></i> Sistem CBT</div>
	<div class="py-2">
		<a href="<?= base_url('admin') ?>" class="<?= $uri === 'admin' ? 'active' : '' ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
		<a href="<?= base_url('admin/pegawai') ?>" class="<?= str_starts_with($uri, 'admin/pegawai') ? 'active' : '' ?>"><i class="bi bi-people-fill"></i> Data Pegawai</a>
		<?php if (($user['role'] ?? '') === 'administrator'): ?>
		<a href="<?= base_url('admin/panitia') ?>" class="<?= str_starts_with($uri, 'admin/panitia') ? 'active' : '' ?>"><i class="bi bi-person-badge-fill"></i> Data Panitia</a>
		<?php endif; ?>
		<a href="<?= base_url('admin/kategori') ?>" class="<?= str_starts_with($uri, 'admin/kategori') ? 'active' : '' ?>"><i class="bi bi-tags-fill"></i> Kategori Tes</a>
		<a href="<?= base_url('admin/soal') ?>" class="<?= str_starts_with($uri, 'admin/soal') ? 'active' : '' ?>"><i class="bi bi-patch-question-fill"></i> Data Soal</a>
		<a href="<?= base_url('admin/ujian') ?>" class="<?= str_starts_with($uri, 'admin/ujian') ? 'active' : '' ?>"><i class="bi bi-calendar-event-fill"></i> Jadwal Ujian</a>
		<a href="<?= base_url('admin/hasil') ?>" class="<?= str_starts_with($uri, 'admin/hasil') ? 'active' : '' ?>"><i class="bi bi-bar-chart-fill"></i> Hasil Ujian</a>
		<a href="<?= base_url('admin/laporan') ?>" class="<?= str_starts_with($uri, 'admin/laporan') ? 'active' : '' ?>"><i class="bi bi-graph-up-arrow"></i> Laporan</a>
		<a href="<?= base_url('logout') ?>" class="text-danger mt-3"><i class="bi bi-box-arrow-right"></i> Logout</a>
	</div>
</div>

<div class="main-content">
	<div class="topbar">
		<div>
			<button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
			<strong><?= esc($title ?? '') ?></strong>
		</div>
		<div class="d-flex align-items-center gap-2">
			<span class="badge bg-primary text-uppercase"><?= esc($user['role'] ?? '') ?></span>
			<span><?= esc($user['nama'] ?? '') ?></span>
		</div>
	</div>

	<?php if ($msg = session()->getFlashdata('success')): ?>
		<div class="alert alert-success alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
	<?php endif; ?>
	<?php if ($msg = session()->getFlashdata('error')): ?>
		<div class="alert alert-danger alert-dismissible fade show"><?= $msg ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
	<?php endif; ?>

	<?= $this->renderSection('content') ?>

	<div class="text-center text-muted small mt-4 mb-3">&copy; <?= date('Y') ?> Sistem CBT &mdash; Computer Based Test</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
