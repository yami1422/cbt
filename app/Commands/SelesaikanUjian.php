<?php

namespace App\Commands;

use App\Models\UjianModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Tandai "selesai" semua jadwal ujian aktif yang tanggal_selesai-nya sudah lewat.
 *
 * Status ini sebenarnya sudah otomatis ter-update saat halaman dashboard/jadwal
 * dibuka. Command ini opsional, untuk dijadwalkan lewat cron / Task Scheduler:
 *
 *   php spark ujian:selesaikan
 */
class SelesaikanUjian extends BaseCommand
{
    protected $group       = 'CBT';
    protected $name        = 'ujian:selesaikan';
    protected $description = 'Ubah status jadwal ujian "aktif" yang sudah lewat tanggal selesai menjadi "selesai".';

    public function run(array $params)
    {
        $jumlah = (new UjianModel())->autoSelesaikanKadaluarsa();
        CLI::write(date('Y-m-d H:i:s') . " - {$jumlah} jadwal ujian diubah ke status 'selesai'.", 'green');
    }
}
