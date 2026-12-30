<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table         = 'tb_kategori_tes';
    protected $primaryKey    = 'id_kategori';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_kategori', 'deskripsi', 'durasi_menit', 'jumlah_soal_tampil',
        'passing_grade', 'acak_soal', 'acak_jawaban', 'status',
    ];

    public function cari(?string $keyword = null): array
    {
        if ($keyword !== null && $keyword !== '') {
            $this->like('nama_kategori', $keyword);
        }

        return $this->orderBy('nama_kategori', 'ASC')->findAll();
    }

    public function aktif(): array
    {
        return $this->where('status', 'aktif')->orderBy('nama_kategori', 'ASC')->findAll();
    }
}
