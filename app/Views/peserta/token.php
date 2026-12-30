<?= $this->extend('layouts/peserta') ?>
<?= $this->section('content') ?>
<div class="row justify-content-center">
	<div class="col-md-6">
		<div class="card shadow-sm">
			<div class="card-body p-4 text-center">
				<i class="bi bi-shield-lock fs-1 text-primary"></i>
				<h5 class="mt-2"><?= esc($peserta['nama_ujian']) ?></h5>
				<p class="text-muted small mb-1">
					Kategori: <?= esc($peserta['nama_kategori']) ?><br>
					Durasi: <?= (int) $peserta['durasi_menit'] ?> menit &bull; Jumlah soal: <?= (int) $peserta['jumlah_soal_tampil'] ?>
				</p>
				<p class="text-muted small mb-0">Jadwal: <?= tgl_indo($peserta['tanggal_mulai']) ?> s/d <?= tgl_indo($peserta['tanggal_selesai']) ?></p>
				<hr>
				<div class="alert alert-warning text-start small py-2 mb-3">
					<i class="bi bi-exclamation-triangle-fill"></i>
					Timer <strong><?= (int) $peserta['durasi_menit'] ?> menit</strong> langsung berjalan begitu Anda menekan <strong>Mulai Ujian</strong>. Pastikan Anda sudah siap.
				</div>
				<p class="mb-2">Masukkan token ujian yang diberikan oleh panitia.</p>
				<form method="post" action="<?= base_url('peserta/ujian/mulai') ?>" id="formMulai">
					<?= csrf_field() ?>
					<input type="hidden" name="id_ujian_peserta" value="<?= (int) $peserta['id_ujian_peserta'] ?>">
					<input type="text" name="token" id="tokenInput" class="form-control form-control-lg text-center mb-1"
						placeholder="TOKEN UJIAN" style="letter-spacing:3px; text-transform:uppercase" maxlength="20"
						autocomplete="off" autocapitalize="characters" spellcheck="false" required autofocus>
					<div id="tokenError" class="text-danger small text-start mb-3 d-none">Token belum diisi.</div>
					<button type="submit" class="btn btn-primary w-100 mt-2" id="btnMulai"><i class="bi bi-play-fill"></i> Mulai Ujian</button>
				</form>
				<p class="text-muted small mt-3 mb-0">Pastikan koneksi internet stabil sebelum memulai.</p>
			</div>
		</div>
	</div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const tokenInput = document.getElementById('tokenInput');
tokenInput.addEventListener('input', function () {
	const pos = this.selectionStart;
	this.value = this.value.toUpperCase().replace(/\s+/g, '');
	this.setSelectionRange(pos, pos);
});
document.getElementById('formMulai').addEventListener('submit', function (e) {
	if (!tokenInput.value.trim()) {
		e.preventDefault();
		document.getElementById('tokenError').classList.remove('d-none');
		return;
	}
	const btn = document.getElementById('btnMulai');
	btn.disabled = true;
	btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memverifikasi...';
});
</script>
<?= $this->endSection() ?>
