<?php

namespace App\Models;

use CodeIgniter\Model;

class SoalModel extends Model
{
    protected $table         = 'tb_soal';
    protected $primaryKey    = 'id_soal';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'id_kategori', 'pertanyaan', 'gambar', 'pilihan_a', 'pilihan_b', 'pilihan_c',
        'pilihan_d', 'pilihan_e', 'kunci_jawaban', 'bobot_nilai', 'level_soal',
    ];

    public function daftar(?int $idKategori = null, ?string $keyword = null): array
    {
        $builder = $this->db->table($this->table)
            ->select('tb_soal.*, tb_kategori_tes.nama_kategori')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_soal.id_kategori');

        if ($idKategori) {
            $builder->where('tb_soal.id_kategori', $idKategori);
        }
        if ($keyword !== null && $keyword !== '') {
            $builder->like('tb_soal.pertanyaan', $keyword);
        }

        return $builder->orderBy('tb_soal.id_soal', 'DESC')->get()->getResultArray();
    }

    /** Ambil soal dari satu kategori (acak atau urut sesuai id) sebanyak $jumlah. */
    public function untukUjian(int $idKategori, int $jumlah, bool $acak = true): array
    {
        $builder = $this->where('id_kategori', $idKategori);
        $acak ? $builder->orderBy('id_soal', 'RANDOM') : $builder->orderBy('id_soal', 'ASC');

        return $builder->findAll($jumlah);
    }
}
