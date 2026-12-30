<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LaporanModel;

/** Laporan hasil ujian per Triwulan, Semester, dan Tahunan. */
class Laporan extends BaseController
{
    private const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index()
    {
        [$jenis, $tahun, $triwulan, $semester] = $this->parameter();
        [$awal, $akhir, $label] = $this->rentang($jenis, $tahun, $triwulan, $semester);

        $model = new LaporanModel();
        $tahunList = $model->tahunTersedia();
        if (! in_array($tahun, $tahunList, true)) {
            $tahunList[] = $tahun;
            rsort($tahunList);
        }

        return view('admin/laporan/index', [
            'title'          => 'Laporan ' . ucfirst($jenis),
            'jenis'          => $jenis,
            'tahun'          => $tahun,
            'triwulan'       => $triwulan,
            'semester'       => $semester,
            'label_periode'  => $label,
            'tahun_tersedia' => $tahunList,
            'summary'        => $model->ringkasan($awal, $akhir),
            'rekap_kategori' => $model->rekapKategori($awal, $akhir),
            'rekap_bulanan'  => $model->rekapBulanan($awal, $akhir),
        ]);
    }

    public function exportExcel()
    {
        [$jenis, $tahun, $triwulan, $semester] = $this->parameter();
        [$awal, $akhir, $label] = $this->rentang($jenis, $tahun, $triwulan, $semester);

        $rows = [];
        foreach ((new LaporanModel())->detail($awal, $akhir) as $r) {
            $rows[] = [
                $r['nip'] ?? '-', $r['nama_pegawai'] ?? '-', $r['nama_ujian'], $r['nama_kategori'],
                $r['nilai_akhir'], $r['keterangan'] === 'lulus' ? 'LULUS' : 'TIDAK LULUS', $r['created_at'],
            ];
        }

        return $this->excelResponse(
            "laporan_{$jenis}_{$tahun}.xls",
            'Laporan ' . $label,
            ['NIP', 'Nama', 'Ujian', 'Kategori', 'Nilai', 'Keterangan', 'Tanggal'],
            $rows
        );
    }

    /** @return array{0:string,1:int,2:int,3:int} jenis, tahun, triwulan, semester */
    private function parameter(): array
    {
        $jenis = (string) $this->request->getGet('jenis');
        if (! in_array($jenis, ['triwulan', 'semester', 'tahunan'], true)) {
            $jenis = 'triwulan';
        }
        $tahun    = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $tahun    = min(max($tahun, 2000), 2100);
        $triwulan = (int) ($this->request->getGet('triwulan') ?: ceil(date('n') / 3));
        $semester = (int) ($this->request->getGet('semester') ?: (date('n') <= 6 ? 1 : 2));

        return [$jenis, $tahun, max(1, min(4, $triwulan)), max(1, min(2, $semester))];
    }

    /** @return array{0:string,1:string,2:string} tanggal awal, tanggal akhir, label periode */
    private function rentang(string $jenis, int $tahun, int $triwulan, int $semester): array
    {
        $b = self::NAMA_BULAN;

        if ($jenis === 'triwulan') {
            $awalBln  = ($triwulan - 1) * 3 + 1;
            $akhirBln = $awalBln + 2;
            $romawi   = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
            $label    = "Triwulan {$romawi[$triwulan]} Tahun {$tahun} ({$b[$awalBln]} - {$b[$akhirBln]})";
        } elseif ($jenis === 'semester') {
            $awalBln  = $semester === 1 ? 1 : 7;
            $akhirBln = $semester === 1 ? 6 : 12;
            $label    = "Semester {$semester} Tahun {$tahun} ({$b[$awalBln]} - {$b[$akhirBln]})";
        } else {
            $awalBln  = 1;
            $akhirBln = 12;
            $label    = "Laporan Tahunan {$tahun}";
        }

        $awal  = sprintf('%04d-%02d-01 00:00:00', $tahun, $awalBln);
        $akhir = date('Y-m-t 23:59:59', strtotime(sprintf('%04d-%02d-01', $tahun, $akhirBln)));

        return [$awal, $akhir, $label];
    }
}
