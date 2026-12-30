<?php

namespace App\Models;

use CodeIgniter\Model;

class HasilModel extends Model
{
    protected $table         = 'tb_hasil_ujian';
    protected $primaryKey    = 'id_hasil';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'id_ujian_peserta', 'jumlah_benar', 'jumlah_salah', 'jumlah_kosong',
        'nilai_akhir', 'keterangan', 'durasi_pengerjaan',
    ];

    /**
     * Hitung nilai dari jawaban peserta lalu simpan (insert/update atomik).
     *
     * @throws \RuntimeException jika data peserta tidak ditemukan
     */
    public function hitungDanSimpan(int $idUjianPeserta): array
    {
        $ujian   = new UjianModel();
        $peserta = $ujian->pesertaUjian($idUjianPeserta);
        if (! $peserta) {
            throw new \RuntimeException("Data peserta ujian #{$idUjianPeserta} tidak ditemukan saat finalisasi.");
        }

        $benar = $salah = $kosong = $totalBobot = $skor = 0;
        foreach ($ujian->jawabanLengkap($idUjianPeserta) as $j) {
            $totalBobot += (int) $j['bobot_nilai'];
            if (empty($j['jawaban_peserta'])) {
                $kosong++;
            } elseif ($j['jawaban_peserta'] === $j['kunci_jawaban']) {
                $benar++;
                $skor += (int) $j['bobot_nilai'];
            } else {
                $salah++;
            }
        }

        $nilai = $totalBobot > 0 ? round(($skor / $totalBobot) * 100, 2) : 0;

        $durasi = '-';
        if (! empty($peserta['waktu_mulai'])) {
            $selesai = ! empty($peserta['waktu_selesai']) ? strtotime($peserta['waktu_selesai']) : time();
            $diff    = max(0, $selesai - strtotime($peserta['waktu_mulai']));
            $durasi  = sprintf('%02d:%02d:%02d', intdiv($diff, 3600), intdiv($diff % 3600, 60), $diff % 60);
        }

        $data = [
            'id_ujian_peserta'  => $idUjianPeserta,
            'jumlah_benar'      => $benar,
            'jumlah_salah'      => $salah,
            'jumlah_kosong'     => $kosong,
            'nilai_akhir'       => $nilai,
            'keterangan'        => $nilai >= (int) $peserta['passing_grade'] ? 'lulus' : 'tidak_lulus',
            'durasi_pengerjaan' => $durasi,
        ];

        // INSERT ... ON DUPLICATE KEY UPDATE (atomik, aman bila terpanggil dua kali bersamaan)
        $this->db->table($this->table)->upsert($data);

        return $data;
    }

    public function daftar(?int $idUjian = null, ?string $keyword = null): array
    {
        $builder = $this->db->table($this->table)
            ->select('tb_hasil_ujian.*, tb_ujian_peserta.id_ujian, tb_ujian_peserta.id_pegawai,
                      tb_pegawai.nama_pegawai, tb_pegawai.nip, tb_ujian.nama_ujian, tb_kategori_tes.nama_kategori')
            ->join('tb_ujian_peserta', 'tb_ujian_peserta.id_ujian_peserta = tb_hasil_ujian.id_ujian_peserta')
            ->join('tb_pegawai', 'tb_pegawai.id_pegawai = tb_ujian_peserta.id_pegawai', 'left')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori');

        if ($idUjian) {
            $builder->where('tb_ujian_peserta.id_ujian', $idUjian);
        }
        if ($keyword !== null && $keyword !== '') {
            $builder->groupStart()
                ->like('tb_pegawai.nama_pegawai', $keyword)
                ->orLike('tb_pegawai.nip', $keyword)
                ->groupEnd();
        }

        return $builder->orderBy('tb_hasil_ujian.nilai_akhir', 'DESC')->get()->getResultArray();
    }

    public function byUjianPeserta(int $idUjianPeserta): ?array
    {
        return $this->where('id_ujian_peserta', $idUjianPeserta)->first();
    }

    /** Riwayat hasil ujian seorang pegawai (untuk dashboard peserta). */
    public function riwayatPegawai(int $idPegawai): array
    {
        return $this->db->table($this->table)
            ->select('tb_hasil_ujian.*, tb_ujian_peserta.id_ujian_peserta, tb_ujian.nama_ujian, tb_kategori_tes.nama_kategori')
            ->join('tb_ujian_peserta', 'tb_ujian_peserta.id_ujian_peserta = tb_hasil_ujian.id_ujian_peserta')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->where('tb_ujian_peserta.id_pegawai', $idPegawai)
            ->orderBy('tb_hasil_ujian.created_at', 'DESC')
            ->get()->getResultArray();
    }
}
