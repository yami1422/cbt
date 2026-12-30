<?php

namespace App\Models;

use CodeIgniter\Model;

/** Query agregasi untuk laporan triwulan / semester / tahunan. */
class LaporanModel extends Model
{
    protected $table      = 'tb_hasil_ujian';
    protected $returnType = 'array';

    public function ringkasan(string $awal, string $akhir): array
    {
        $row = $this->db->table('tb_hasil_ujian')
            ->select("COUNT(*) AS total_peserta,
                      COALESCE(SUM(keterangan = 'lulus'), 0) AS jumlah_lulus,
                      COALESCE(SUM(keterangan = 'tidak_lulus'), 0) AS jumlah_tidak_lulus,
                      COALESCE(ROUND(AVG(nilai_akhir), 2), 0) AS rata_rata_nilai", false)
            ->where('created_at >=', $awal)
            ->where('created_at <=', $akhir)
            ->get()->getRowArray();

        return $row ?: ['total_peserta' => 0, 'jumlah_lulus' => 0, 'jumlah_tidak_lulus' => 0, 'rata_rata_nilai' => 0];
    }

    public function rekapKategori(string $awal, string $akhir): array
    {
        return $this->db->table('tb_hasil_ujian')
            ->select("tb_kategori_tes.id_kategori, tb_kategori_tes.nama_kategori,
                      COUNT(*) AS total_peserta,
                      SUM(tb_hasil_ujian.keterangan = 'lulus') AS jumlah_lulus,
                      SUM(tb_hasil_ujian.keterangan = 'tidak_lulus') AS jumlah_tidak_lulus,
                      ROUND(AVG(tb_hasil_ujian.nilai_akhir), 2) AS rata_rata_nilai", false)
            ->join('tb_ujian_peserta', 'tb_ujian_peserta.id_ujian_peserta = tb_hasil_ujian.id_ujian_peserta')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->where('tb_hasil_ujian.created_at >=', $awal)
            ->where('tb_hasil_ujian.created_at <=', $akhir)
            ->groupBy('tb_kategori_tes.id_kategori, tb_kategori_tes.nama_kategori')
            ->orderBy('tb_kategori_tes.nama_kategori', 'ASC')
            ->get()->getResultArray();
    }

    public function rekapBulanan(string $awal, string $akhir): array
    {
        return $this->db->table('tb_hasil_ujian')
            ->select("MONTH(created_at) AS bulan, COUNT(*) AS total_peserta,
                      SUM(keterangan = 'lulus') AS jumlah_lulus,
                      ROUND(AVG(nilai_akhir), 2) AS rata_rata_nilai", false)
            ->where('created_at >=', $awal)
            ->where('created_at <=', $akhir)
            ->groupBy('MONTH(created_at)')
            ->orderBy('bulan', 'ASC')
            ->get()->getResultArray();
    }

    public function detail(string $awal, string $akhir): array
    {
        return $this->db->table('tb_hasil_ujian')
            ->select('tb_hasil_ujian.*, tb_pegawai.nip, tb_pegawai.nama_pegawai, tb_ujian.nama_ujian, tb_kategori_tes.nama_kategori')
            ->join('tb_ujian_peserta', 'tb_ujian_peserta.id_ujian_peserta = tb_hasil_ujian.id_ujian_peserta')
            ->join('tb_pegawai', 'tb_pegawai.id_pegawai = tb_ujian_peserta.id_pegawai', 'left')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->where('tb_hasil_ujian.created_at >=', $awal)
            ->where('tb_hasil_ujian.created_at <=', $akhir)
            ->orderBy('tb_hasil_ujian.created_at', 'ASC')
            ->get()->getResultArray();
    }

    /** @return list<int> tahun-tahun yang memiliki data hasil ujian (terbaru dulu) */
    public function tahunTersedia(): array
    {
        $rows = $this->db->table('tb_hasil_ujian')
            ->select('DISTINCT YEAR(created_at) AS tahun', false)
            ->orderBy('tahun', 'DESC')
            ->get()->getResultArray();

        return array_map('intval', array_column($rows, 'tahun'));
    }
}
