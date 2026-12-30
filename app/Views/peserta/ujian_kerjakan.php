<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Mengerjakan Ujian - <?= esc($peserta['nama_ujian']) ?></title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
	<style>
		body { background:#eef1f5; font-family:'Segoe UI',Arial,sans-serif; }
		.exam-topbar { background:#1f2937; color:#fff; padding:12px 20px; }
		.timer-box { background:#111827; padding:6px 16px; border-radius:8px; font-size:20px; font-weight:700; letter-spacing:1px; }
		.timer-box.danger { background:#b91c1c; animation:pulse 1s infinite; }
		@keyframes pulse { 0%,100%{opacity:1;} 50%{opacity:.6;} }
		.nav-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:6px; }
		.nav-grid button { border:1px solid #d1d5db; background:#fff; border-radius:6px; padding:8px 0; font-size:13px; cursor:pointer; }
		.nav-grid button.answered { background:#198754; color:#fff; border-color:#198754; }
		.nav-grid button.ragu { background:#ffc107; border-color:#ffc107; }
		.nav-grid button.active { outline:3px solid #3b82f6; }
		.option-item { border:1px solid #e5e7eb; border-radius:8px; padding:12px 15px; margin-bottom:10px; cursor:pointer; transition:.15s; }
		.option-item:hover { background:#f8fafc; }
		.option-item.selected { background:#eff6ff; border-color:#3b82f6; }
		.soal-card { min-height:320px; }
		.pertanyaan { white-space:pre-line; }
		#saveStatus { font-size:12px; min-height:18px; }
		#saveStatus.saving { color:#b45309; } #saveStatus.saved { color:#198754; } #saveStatus.failed { color:#dc2626; }
	</style>
</head>
<body>

<div class="exam-topbar d-flex justify-content-between align-items-center flex-wrap gap-2">
	<div>
		<strong><?= esc($peserta['nama_ujian']) ?></strong>
		<div class="small text-white-50"><?= esc($peserta['nama_kategori']) ?> &bull; <?= esc($peserta['nama_pegawai'] ?? '') ?></div>
	</div>
	<div id="timerBox" class="timer-box"><i class="bi bi-stopwatch"></i> <span id="timerText">--:--:--</span></div>
</div>

<div class="container-fluid py-4">
	<div class="row g-3">
		<div class="col-lg-9">
			<div class="card soal-card">
				<div class="card-body"><div id="soalContainer"></div></div>
				<div class="card-footer bg-white">
					<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
						<button class="btn btn-outline-secondary" id="btnPrev"><i class="bi bi-arrow-left"></i> Sebelumnya</button>
						<div class="text-center">
							<button class="btn btn-outline-warning" id="btnRagu"><i class="bi bi-flag"></i> Tandai Ragu-ragu</button>
							<div id="saveStatus" class="mt-1">&nbsp;</div>
						</div>
						<button class="btn btn-outline-secondary" id="btnNext">Selanjutnya <i class="bi bi-arrow-right"></i></button>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="card">
				<div class="card-body">
					<h6 class="mb-3">Navigasi Soal</h6>
					<div class="nav-grid" id="navGrid"></div>
					<hr>
					<div class="small mb-2"><span class="badge bg-success">&nbsp;</span> Terjawab</div>
					<div class="small mb-2"><span class="badge bg-warning">&nbsp;</span> Ragu-ragu</div>
					<div class="small mb-3"><span class="badge bg-light border">&nbsp;</span> Belum dijawab</div>
					<button class="btn btn-danger w-100" id="btnSelesai"><i class="bi bi-check2-circle"></i> Selesai &amp; Kumpulkan</button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Modal konfirmasi -->
<div class="modal fade" id="modalSelesai" tabindex="-1" data-bs-backdrop="static">
	<div class="modal-dialog"><div class="modal-content">
		<div class="modal-header"><h5 class="modal-title">Konfirmasi Kumpulkan Jawaban</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
		<div class="modal-body">
			<p>Anda telah menjawab <strong id="jumlahTerjawab">0</strong> dari <strong id="jumlahTotal">0</strong> soal.</p>
			<div id="peringatanBelumSelesai" class="alert alert-warning small py-2 d-none">Masih ada soal yang belum dijawab. Soal kosong tidak mendapat nilai.</div>
			<p class="text-danger small mb-0">Jawaban tidak dapat diubah setelah dikumpulkan. Yakin ingin mengakhiri ujian?</p>
		</div>
		<div class="modal-footer">
			<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal, Periksa Lagi</button>
			<form method="post" action="<?= base_url('peserta/ujian/selesai') ?>" id="formSelesai">
				<?= csrf_field() ?>
				<input type="hidden" name="id_ujian_peserta" value="<?= (int) $peserta['id_ujian_peserta'] ?>">
				<button type="submit" class="btn btn-danger" id="btnKonfirmasiSelesai">Ya, Kumpulkan Sekarang</button>
			</form>
		</div>
	</div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const soalList   = <?= json_encode($soal_list, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
const BASE_URL   = <?= json_encode(base_url()) ?>;
const CSRF_NAME  = <?= json_encode(csrf_token()) ?>;
const CSRF_HASH  = <?= json_encode(csrf_hash()) ?>;
let sisaWaktu    = Math.max(0, <?= (int) $sisa_waktu ?>);
let currentIndex = 0;
let submitting   = false;

function esc(t) {
	const d = document.createElement('div');
	d.textContent = t == null ? '' : String(t);
	return d.innerHTML;
}

// ---------- navigasi ----------
function renderNavGrid() {
	const nav = document.getElementById('navGrid');
	nav.innerHTML = '';
	soalList.forEach((s, i) => {
		const btn = document.createElement('button');
		btn.type = 'button';
		btn.textContent = i + 1;
		if (s.jawaban_peserta) btn.classList.add('answered');
		if (parseInt(s.ragu_ragu) === 1) btn.classList.add('ragu');
		if (i === currentIndex) btn.classList.add('active');
		btn.onclick = () => { currentIndex = i; renderSoal(); };
		nav.appendChild(btn);
	});
}

// ---------- tampilan soal ----------
function renderSoal() {
	const s = soalList[currentIndex];
	// urutan_opsi = urutan huruf ASLI yang tampil (mis. "CADB"); label tampil selalu A,B,C,D(,E)
	const order = (s.urutan_opsi || 'ABCD').split('');
	let options = '';
	order.forEach((key, idx) => {
		const text = s['pilihan_' + key.toLowerCase()];
		if (text === null || text === undefined || text === '') return;
		const selected = s.jawaban_peserta === key ? 'selected' : '';
		options += `<div class="option-item ${selected}" onclick="pilihJawaban('${key}')"><strong>${String.fromCharCode(65 + idx)}.</strong> ${esc(text)}</div>`;
	});
	const gambar = s.gambar ? `<img src="${BASE_URL}uploads/soal/${encodeURIComponent(s.gambar)}" class="img-fluid rounded border mb-3" style="max-height:280px">` : '';

	document.getElementById('soalContainer').innerHTML = `
		<div class="d-flex justify-content-between mb-3"><span class="badge bg-primary">Soal ${currentIndex + 1} dari ${soalList.length}</span></div>
		${gambar}
		<p class="fs-5 pertanyaan">${esc(s.pertanyaan)}</p>
		<div class="mt-3">${options}</div>`;

	document.getElementById('btnRagu').classList.toggle('active', parseInt(s.ragu_ragu) === 1);
	document.getElementById('btnPrev').disabled = currentIndex === 0;
	document.getElementById('btnNext').disabled = currentIndex === soalList.length - 1;
	setSaveStatus('idle');
	renderNavGrid();
}

// ---------- auto-save ----------
function setSaveStatus(state) {
	const el = document.getElementById('saveStatus');
	el.className = 'mt-1';
	if (state === 'saving')      { el.textContent = 'Menyimpan...';                      el.classList.add('saving'); }
	else if (state === 'saved')  { el.textContent = '✓ Jawaban tersimpan';               el.classList.add('saved'); }
	else if (state === 'failed') { el.textContent = '⚠ Gagal menyimpan, mencoba lagi...'; el.classList.add('failed'); }
	else                         { el.innerHTML = '&nbsp;'; }
}

function pilihJawaban(key) {
	soalList[currentIndex].jawaban_peserta = key;
	renderSoal();
	simpanKeServer(currentIndex);
}

function simpanKeServer(index, percobaan = 1) {
	const s = soalList[index];
	setSaveStatus('saving');
	const body = new URLSearchParams({
		id_ujian_soal: s.id_ujian_soal,
		jawaban: s.jawaban_peserta || '',
		ragu_ragu: parseInt(s.ragu_ragu) === 1 ? 1 : 0
	});
	body.append(CSRF_NAME, CSRF_HASH);

	fetch(BASE_URL + 'peserta/ujian/simpan-jawaban', {
		method: 'POST',
		headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
		body
	})
	.then(res => res.json())
	.then(data => { if (data.status === 'ok') setSaveStatus('saved'); else throw new Error(data.message || 'gagal'); })
	.catch(() => {
		setSaveStatus('failed');
		if (percobaan < 3) setTimeout(() => simpanKeServer(index, percobaan + 1), 1500);
	});
}

document.getElementById('btnRagu').addEventListener('click', () => {
	const s = soalList[currentIndex];
	s.ragu_ragu = parseInt(s.ragu_ragu) === 1 ? 0 : 1;
	renderSoal();
	simpanKeServer(currentIndex);
});
document.getElementById('btnPrev').addEventListener('click', () => { if (currentIndex > 0) { currentIndex--; renderSoal(); } });
document.getElementById('btnNext').addEventListener('click', () => { if (currentIndex < soalList.length - 1) { currentIndex++; renderSoal(); } });

document.getElementById('btnSelesai').addEventListener('click', () => {
	const terjawab = soalList.filter(s => s.jawaban_peserta).length;
	document.getElementById('jumlahTerjawab').textContent = terjawab;
	document.getElementById('jumlahTotal').textContent = soalList.length;
	document.getElementById('peringatanBelumSelesai').classList.toggle('d-none', terjawab >= soalList.length);
	new bootstrap.Modal(document.getElementById('modalSelesai')).show();
});

// cegah submit ganda (klik ganda / tabrakan dengan auto-submit)
document.getElementById('formSelesai').addEventListener('submit', function (e) {
	if (submitting) { e.preventDefault(); return; }
	submitting = true;
	const btn = document.getElementById('btnKonfirmasiSelesai');
	btn.disabled = true;
	btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengumpulkan...';
});

// ---------- timer ----------
function formatWaktu(d) {
	d = Math.max(0, d);
	const p = n => String(n).padStart(2, '0');
	return `${p(Math.floor(d / 3600))}:${p(Math.floor((d % 3600) / 60))}:${p(d % 60)}`;
}
const timerInterval = setInterval(updateTimer, 1000);
function updateTimer() {
	document.getElementById('timerText').textContent = formatWaktu(sisaWaktu);
	if (sisaWaktu <= 300) document.getElementById('timerBox').classList.add('danger');
	if (sisaWaktu <= 0) {
		clearInterval(timerInterval);
		if (!submitting) {
			submitting = true;
			alert('Waktu ujian telah habis. Jawaban akan otomatis dikumpulkan.');
			document.getElementById('formSelesai').submit();
		}
		return;
	}
	sisaWaktu--;
}
updateTimer();
renderSoal();

window.addEventListener('beforeunload', function (e) {
	if (submitting) return;
	e.preventDefault();
	e.returnValue = '';
});
</script>
</body>
</html>
