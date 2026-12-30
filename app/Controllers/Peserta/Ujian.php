<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\HasilModel;
use App\Models\UjianModel;

/**
 * Alur peserta: halaman token -> verifikasi (mulai) -> mengerjakan soal ->
 * auto-save jawaban (AJAX) -> selesai -> hasil.
 */
class Ujian extends BaseController
{
    private UjianModel $ujian;
    private HasilModel $hasil;

    public function __construct()
    {
        $this->ujian = new UjianModel();
        $this->hasil = new HasilModel();
    }

    /** Halaman input token. */
    public function index(int $idUjianPeserta)
    {
        $this->ujian->autoSelesaikanKadaluarsa();

        $peserta = $this->milikSaya($idUjianPeserta);
        if (! $peserta) {
            return redirect()->to('/peserta')->with('error', 'Data ujian tidak ditemukan.');
        }
        if ($peserta['status'] === 'selesai') {
            return redirect()->to('/peserta/ujian/hasil/' . $idUjianPeserta);
        }
        if ($peserta['status'] === 'sedang_mengerjakan') {
            return redirect()->to('/peserta/ujian/kerjakan/' . $idUjianPeserta);
        }

        if ($pesan = $this->cekBolehMulai($peserta)) {
            return redirect()->to('/peserta')->with('error', $pesan);
        }

        return view('peserta/token', ['title' => 'Konfirmasi Ujian', 'peserta' => $peserta]);
    }

    /** Verifikasi token lalu mulai ujian (soal di-generate satu kali). */
    public function mulai()
    {
        $id      = (int) $this->request->getPost('id_ujian_peserta');
        $token   = strtoupper(preg_replace('/\s+/', '', (string) $this->request->getPost('token')));
        $peserta = $this->milikSaya($id);

        if (! $peserta) {
            return redirect()->to('/peserta')->with('error', 'Data ujian tidak ditemukan.');
        }
        if ($peserta['status'] === 'selesai') {
            return redirect()->to('/peserta/ujian/hasil/' . $id);
        }
        if ($token === '') {
            return redirect()->to('/peserta/ujian/' . $id)->with('error', 'Token ujian wajib diisi.');
        }
        if (! hash_equals(strtoupper((string) $peserta['token']), $token)) {
            return redirect()->to('/peserta/ujian/' . $id)
                ->with('error', 'Token ujian yang Anda masukkan salah. Silakan periksa kembali dan coba lagi.');
        }

        if ($peserta['status'] === 'belum_login') {
            if ($pesan = $this->cekBolehMulai($peserta)) {
                return redirect()->to('/peserta')->with('error', $pesan);
            }
            $this->ujian->generateSoalUjian($peserta);
            $this->ujian->tandaiMulai($id);
        }

        return redirect()->to('/peserta/ujian/kerjakan/' . $id);
    }

    /** Halaman pengerjaan soal. */
    public function kerjakan(int $idUjianPeserta)
    {
        $peserta = $this->milikSaya($idUjianPeserta);
        if (! $peserta) {
            return redirect()->to('/peserta')->with('error', 'Data ujian tidak ditemukan.');
        }
        if ($peserta['status'] === 'selesai') {
            return redirect()->to('/peserta/ujian/hasil/' . $idUjianPeserta);
        }
        if ($peserta['status'] === 'belum_login' || empty($peserta['waktu_mulai'])) {
            return redirect()->to('/peserta/ujian/' . $idUjianPeserta);
        }

        $soal = $this->ujian->soalUjian($idUjianPeserta);
        if ($soal === []) {
            $this->ujian->generateSoalUjian($peserta);
            $soal = $this->ujian->soalUjian($idUjianPeserta);
        }

        // Sisa waktu dihitung dari waktu_mulai di SERVER (tidak bisa dimanipulasi dari browser)
        $sisa = ((int) $peserta['durasi_menit'] * 60) - (time() - strtotime($peserta['waktu_mulai']));

        if ($sisa <= 0 || $soal === []) {
            // Waktu habis (atau tidak ada soal): finalisasi di server tanpa menampilkan soal lagi
            return $this->finalisasi($idUjianPeserta);
        }

        return view('peserta/ujian_kerjakan', [
            'title'      => 'Mengerjakan Ujian',
            'peserta'    => $peserta,
            'soal_list'  => $soal,
            'sisa_waktu' => $sisa,
        ]);
    }

    /** Auto-save jawaban (AJAX, mengembalikan JSON). */
    public function simpanJawaban()
    {
        $idSoal  = (int) $this->request->getPost('id_ujian_soal');
        $jawaban = strtoupper(trim((string) $this->request->getPost('jawaban')));
        $ragu    = $this->request->getPost('ragu_ragu') ? 1 : 0;

        if ($idSoal <= 0) {
            return $this->json('error', 'Data soal tidak valid.');
        }

        // Validasi kepemilikan: soal ini harus milik peserta yang sedang login
        $owner = $this->ujian->pesertaBySoal($idSoal);
        if (! $owner || (int) $owner['id_pegawai'] !== (int) $this->user['ref_id']) {
            return $this->json('error', 'Akses tidak diizinkan.');
        }
        if ($owner['status'] !== 'sedang_mengerjakan') {
            return $this->json('error', 'Sesi ujian sudah tidak aktif.');
        }

        $mulai = strtotime((string) $owner['waktu_mulai']);
        if (! $mulai || (time() - $mulai) > ((int) $owner['durasi_menit'] * 60)) {
            return $this->json('error', 'Waktu ujian sudah habis.');
        }
        if ($jawaban !== '' && ! in_array($jawaban, ['A', 'B', 'C', 'D', 'E'], true)) {
            return $this->json('error', 'Jawaban tidak valid.');
        }

        $ok = $this->ujian->simpanJawaban($idSoal, $jawaban !== '' ? $jawaban : null, $ragu);

        return $this->json($ok ? 'ok' : 'error');
    }

    /** Kumpulkan jawaban (manual atau auto-submit saat waktu habis). */
    public function selesai()
    {
        $id      = (int) $this->request->getPost('id_ujian_peserta');
        $peserta = $this->milikSaya($id);
        if (! $peserta) {
            return redirect()->to('/peserta')->with('error', 'Data ujian tidak ditemukan.');
        }
        if ($peserta['status'] === 'belum_login') {
            return redirect()->to('/peserta/ujian/' . $id);
        }

        return $this->finalisasi($id);
    }

    /** Halaman hasil (juga dipakai untuk cetak). */
    public function hasil(int $idUjianPeserta)
    {
        $peserta = $this->milikSaya($idUjianPeserta);
        if (! $peserta) {
            return redirect()->to('/peserta')->with('error', 'Data ujian tidak ditemukan.');
        }
        if ($peserta['status'] !== 'selesai') {
            return redirect()->to('/peserta/ujian/' . $idUjianPeserta);
        }

        return view('peserta/hasil', [
            'title'   => 'Hasil Ujian',
            'peserta' => $peserta,
            'hasil'   => $this->hasil->byUjianPeserta($idUjianPeserta),
        ]);
    }

    // ------------------------------------------------------------------

    /** Ambil data peserta ujian hanya jika milik pegawai yang sedang login. */
    private function milikSaya(int $idUjianPeserta): ?array
    {
        if ($idUjianPeserta <= 0) {
            return null;
        }
        $peserta = $this->ujian->pesertaUjian($idUjianPeserta);

        return ($peserta && (int) $peserta['id_pegawai'] === (int) $this->user['ref_id']) ? $peserta : null;
    }

    /** Pesan alasan jika peserta (yang belum mulai) belum/tidak boleh memulai ujian; null jika boleh. */
    private function cekBolehMulai(array $peserta): ?string
    {
        if ($peserta['status_ujian'] !== 'aktif') {
            return 'Ujian ini belum/tidak diaktifkan oleh panitia.';
        }
        $now = time();
        if ($now < strtotime($peserta['tanggal_mulai'])) {
            return 'Ujian belum dapat dimulai. Jadwal dimulai pada ' . tgl_indo($peserta['tanggal_mulai']) . '.';
        }
        if ($now > strtotime($peserta['tanggal_selesai'])) {
            return 'Waktu pelaksanaan ujian ini sudah berakhir.';
        }

        return null;
    }

    private function finalisasi(int $idUjianPeserta)
    {
        try {
            $this->ujian->tandaiSelesai($idUjianPeserta);
            $this->hasil->hitungDanSimpan($idUjianPeserta);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal finalisasi ujian #' . $idUjianPeserta . ': ' . $e->getMessage());

            return redirect()->to('/peserta')->with(
                'error',
                'Terjadi kendala saat menyimpan hasil ujian. Silakan hubungi panitia dan sebutkan waktu kejadian ini.'
            );
        }

        return redirect()->to('/peserta/ujian/hasil/' . $idUjianPeserta);
    }

    private function json(string $status, string $message = '')
    {
        return $this->response->setJSON(['status' => $status, 'message' => $message]);
    }
}
