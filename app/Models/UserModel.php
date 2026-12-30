<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'tb_users';
    protected $primaryKey    = 'id_user';
    protected $returnType    = 'array';
    protected $allowedFields = ['username', 'password', 'role', 'ref_id', 'foto', 'status', 'last_login'];

    /** Nama tampilan user berdasarkan role (pegawai / panitia / administrator). */
    public function namaByRole(string $role, $refId): string
    {
        if ($role === 'peserta') {
            $row = (new PegawaiModel())->find($refId);

            return $row['nama_pegawai'] ?? '-';
        }
        if ($role === 'panitia') {
            $row = (new PanitiaModel())->find($refId);

            return $row['nama_panitia'] ?? '-';
        }

        return 'Administrator';
    }
}
