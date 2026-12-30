<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\HasilModel;
use App\Models\UjianModel;

class Hasil extends BaseController
{
    private HasilModel $hasil;
    private UjianModel $ujian;

    public function __construct()
    {
        $this->hasil = new HasilModel();
        $this->ujian = new UjianModel();
    }

    public function index()
    {
        $idUjian = (int) $this->request->getGet('ujian');
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/hasil/index', [
            'title'          => 'Hasil Ujian',
            'list'           => $this->hasil->daftar($idUjian ?: null, $keyword),
            'ujian_list'     => $this->ujian->daftarJadwal(),
            'selected_ujian' => $idUjian,
            'keyword'        => $keyword,
        ]);
    }

    public function detail(int $idUjianPeserta)
    {
        $peserta = $this->ujian->pesertaUjian($idUjianPeserta);
        if (! $peserta) {
            return redirect()->to('/admin/hasil')->with('error', 'Data hasil ujian tidak ditemukan.');
        }

        return view('admin/hasil/detail', [
            'title'   => 'Detail Hasil Ujian',
            'peserta' => $peserta,
            'hasil'   => $this->hasil->byUjianPeserta($idUjianPeserta),
            'jawaban' => $this->ujian->jawabanLengkap($idUjianPeserta),
        ]);
    }

    public function exportExcel()
    {
        $idUjian = (int) $this->request->getGet('ujian');
        $rows    = [];
        foreach ($this->hasil->daftar($idUjian ?: null) as $r) {
            $rows[] = [
                $r['nip'] ?? '-', $r['nama_pegawai'] ?? '-', $r['nama_ujian'], $r['nama_kategori'],
                $r['jumlah_benar'], $r['jumlah_salah'], $r['jumlah_kosong'], $r['nilai_akhir'],
                $r['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS',
            ];
        }

        return $this->excelResponse(
            'hasil_ujian.xls',
            'Hasil Ujian',
            ['NIP', 'Nama', 'Ujian', 'Kategori', 'Benar', 'Salah', 'Kosong', 'Nilai', 'Keterangan'],
            $rows
        );
    }
}
