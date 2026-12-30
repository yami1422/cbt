<?php

namespace App\Controllers\Peserta;

use App\Controllers\BaseController;
use App\Models\HasilModel;
use App\Models\UjianModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $ujian = new UjianModel();
        // Otomatis tandai "selesai" jadwal yang sudah lewat agar tidak tampil sebagai bisa dikerjakan
        $ujian->autoSelesaikanKadaluarsa();

        $idPegawai = (int) $this->user['ref_id'];

        return view('peserta/dashboard', [
            'title'       => 'Dashboard Peserta',
            'ujian_aktif' => $ujian->ujianAktifPegawai($idPegawai),
            'riwayat'     => (new HasilModel())->riwayatPegawai($idPegawai),
        ]);
    }
}
