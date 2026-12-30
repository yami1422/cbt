<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\PanitiaModel;
use App\Models\PegawaiModel;
use App\Models\UjianModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $ujian = new UjianModel();
        // Otomatis tandai "selesai" jadwal yang tanggal_selesai-nya sudah lewat
        $ujian->autoSelesaikanKadaluarsa();

        $jadwal = $ujian->daftarJadwal();

        return view('admin/dashboard', [
            'title'          => 'Dashboard',
            'total_pegawai'  => (new PegawaiModel())->countAllResults(),
            'total_panitia'  => (new PanitiaModel())->countAllResults(),
            'total_kategori' => (new KategoriModel())->countAllResults(),
            'total_ujian'    => count($jadwal),
            'ujian_terbaru'  => array_slice($jadwal, 0, 5),
        ]);
    }
}
