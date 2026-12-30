<?php

namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table         = 'tb_pegawai';
    protected $primaryKey    = 'id_pegawai';
    protected $returnType    = 'array';
    protected $allowedFields = ['nip', 'nama_pegawai', 'jenis_kelamin', 'jabatan', 'unit_kerja', 'email', 'no_hp', 'alamat'];

    public function cari(?string $keyword = null): array
    {
        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()
                ->like('nama_pegawai', $keyword)
                ->orLike('nip', $keyword)
                ->orLike('jabatan', $keyword)
                ->groupEnd();
        }

        return $this->orderBy('nama_pegawai', 'ASC')->findAll();
    }
}
