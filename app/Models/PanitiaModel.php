<?php

namespace App\Models;

use CodeIgniter\Model;

class PanitiaModel extends Model
{
    protected $table         = 'tb_panitia';
    protected $primaryKey    = 'id_panitia';
    protected $returnType    = 'array';
    protected $allowedFields = ['nip', 'nama_panitia', 'jabatan', 'email', 'no_hp'];

    public function cari(?string $keyword = null): array
    {
        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()->like('nama_panitia', $keyword)->orLike('nip', $keyword)->groupEnd();
        }

        return $this->orderBy('nama_panitia', 'ASC')->findAll();
    }
}
