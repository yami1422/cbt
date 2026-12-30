<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model jadwal ujian (tb_ujian) + seluruh operasi terkait peserta ujian,
 * soal per peserta, dan jawaban.
 */
class UjianModel extends Model
{
    protected $table         = 'tb_ujian';
    protected $primaryKey    = 'id_ujian';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama_ujian', 'id_kategori', 'tanggal_mulai', 'tanggal_selesai', 'id_panitia', 'status'];

    // ===================== JADWAL UJIAN =====================

    /**
     * Otomatis ubah status 'aktif' -> 'selesai' untuk jadwal yang
     * tanggal_selesai-nya sudah terlewati.
     *
     * @return int jumlah jadwal yang diubah
     */
    public function autoSelesaikanKadaluarsa(): int
    {
        $this->db->table($this->table)
            ->where('status', 'aktif')
            ->where('tanggal_selesai <', date('Y-m-d H:i:s'))
            ->update(['status' => 'selesai']);

        return $this->db->affectedRows();
    }

    public function daftarJadwal(?string $keyword = null): array
    {
        $builder = $this->db->table($this->table)
            ->select('tb_ujian.*, tb_kategori_tes.nama_kategori, tb_kategori_tes.durasi_menit, tb_panitia.nama_panitia')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->join('tb_panitia', 'tb_panitia.id_panitia = tb_ujian.id_panitia', 'left');

        if ($keyword !== null && $keyword !== '') {
            $builder->like('tb_ujian.nama_ujian', $keyword);
        }

        return $builder->orderBy('tb_ujian.tanggal_mulai', 'DESC')->get()->getResultArray();
    }

    // ===================== PESERTA UJIAN =====================

    public function pesertaByUjian(int $idUjian): array
    {
        return $this->db->table('tb_ujian_peserta')
            ->select('tb_ujian_peserta.*, tb_pegawai.nama_pegawai, tb_pegawai.nip')
            ->join('tb_pegawai', 'tb_pegawai.id_pegawai = tb_ujian_peserta.id_pegawai')
            ->where('tb_ujian_peserta.id_ujian', $idUjian)
            ->orderBy('tb_pegawai.nama_pegawai', 'ASC')
            ->get()->getResultArray();
    }

    /** Daftarkan pegawai ke ujian + buat token unik. Return false jika sudah terdaftar. */
    public function tambahPeserta(int $idUjian, int $idPegawai): bool
    {
        $ada = $this->db->table('tb_ujian_peserta')
            ->where('id_ujian', $idUjian)->where('id_pegawai', $idPegawai)
            ->countAllResults();
        if ($ada > 0) {
            return false;
        }

        return (bool) $this->db->table('tb_ujian_peserta')->insert([
            'id_ujian'   => $idUjian,
            'id_pegawai' => $idPegawai,
            'token'      => strtoupper(bin2hex(random_bytes(4))), // 8 karakter acak (0-9, A-F)
            'status'     => 'belum_login',
        ]);
    }

    public function hapusPeserta(int $idUjianPeserta): bool
    {
        return (bool) $this->db->table('tb_ujian_peserta')->where('id_ujian_peserta', $idUjianPeserta)->delete();
    }

    /** Ujian berstatus aktif yang diikuti seorang pegawai (untuk dashboard peserta). */
    public function ujianAktifPegawai(int $idPegawai): array
    {
        return $this->db->table('tb_ujian_peserta')
            ->select('tb_ujian_peserta.*, tb_ujian.nama_ujian, tb_ujian.tanggal_mulai, tb_ujian.tanggal_selesai, tb_ujian.id_kategori, tb_kategori_tes.durasi_menit, tb_kategori_tes.nama_kategori')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->where('tb_ujian_peserta.id_pegawai', $idPegawai)
            // tampilkan ujian aktif, serta ujian yang sedang dikerjakan walau jadwalnya sudah ditutup
            ->groupStart()
                ->where('tb_ujian.status', 'aktif')
                ->orWhere('tb_ujian_peserta.status', 'sedang_mengerjakan')
            ->groupEnd()
            ->orderBy('tb_ujian.tanggal_mulai', 'ASC')
            ->get()->getResultArray();
    }

    /** Data lengkap satu peserta ujian (ujian, kategori, dan identitas pegawai). */
    public function pesertaUjian(int $idUjianPeserta): ?array
    {
        $row = $this->db->table('tb_ujian_peserta')
            ->select('tb_ujian_peserta.*, tb_ujian.nama_ujian, tb_ujian.tanggal_mulai, tb_ujian.tanggal_selesai,
                      tb_ujian.status AS status_ujian, tb_ujian.id_kategori,
                      tb_kategori_tes.durasi_menit, tb_kategori_tes.nama_kategori, tb_kategori_tes.passing_grade,
                      tb_kategori_tes.jumlah_soal_tampil, tb_kategori_tes.acak_soal, tb_kategori_tes.acak_jawaban,
                      tb_pegawai.nip, tb_pegawai.nama_pegawai, tb_pegawai.jabatan, tb_pegawai.unit_kerja')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->join('tb_pegawai', 'tb_pegawai.id_pegawai = tb_ujian_peserta.id_pegawai', 'left')
            ->where('tb_ujian_peserta.id_ujian_peserta', $idUjianPeserta)
            ->get()->getRowArray();

        return $row ?: null;
    }

    /** Data kepemilikan sebuah baris soal-ujian (validasi keamanan auto-save). */
    public function pesertaBySoal(int $idUjianSoal): ?array
    {
        $row = $this->db->table('tb_ujian_soal')
            ->select('tb_ujian_soal.id_ujian_soal, tb_ujian_peserta.id_ujian_peserta, tb_ujian_peserta.id_pegawai,
                      tb_ujian_peserta.status, tb_ujian_peserta.waktu_mulai, tb_kategori_tes.durasi_menit')
            ->join('tb_ujian_peserta', 'tb_ujian_peserta.id_ujian_peserta = tb_ujian_soal.id_ujian_peserta')
            ->join('tb_ujian', 'tb_ujian.id_ujian = tb_ujian_peserta.id_ujian')
            ->join('tb_kategori_tes', 'tb_kategori_tes.id_kategori = tb_ujian.id_kategori')
            ->where('tb_ujian_soal.id_ujian_soal', $idUjianSoal)
            ->get()->getRowArray();

        return $row ?: null;
    }

    public function updateStatusPeserta(int $idUjianPeserta, array $data): bool
    {
        return (bool) $this->db->table('tb_ujian_peserta')->where('id_ujian_peserta', $idUjianPeserta)->update($data);
    }

    // ===================== SOAL & JAWABAN PER PESERTA =====================

    /**
     * Buat daftar soal (acak) untuk seorang peserta. Aman dipanggil berulang/bersamaan:
     * baris peserta dikunci sehingga soal hanya di-generate satu kali.
     *
     * @param array $ujianPeserta hasil pesertaUjian()
     *
     * @return int jumlah soal yang dibuat (0 jika sudah pernah dibuat)
     */
    public function generateSoalUjian(array $ujianPeserta): int
    {
        $id = (int) $ujianPeserta['id_ujian_peserta'];

        $this->db->transStart();
        $this->db->query('SELECT id_ujian_peserta FROM tb_ujian_peserta WHERE id_ujian_peserta = ? FOR UPDATE', [$id]);

        $sudahAda = $this->db->table('tb_ujian_soal')->where('id_ujian_peserta', $id)->countAllResults();
        if ($sudahAda > 0) {
            $this->db->transComplete();

            return 0;
        }

        $jumlah = max(1, (int) ($ujianPeserta['jumlah_soal_tampil'] ?? 20));
        $soal   = (new SoalModel())->untukUjian((int) $ujianPeserta['id_kategori'], $jumlah, (bool) $ujianPeserta['acak_soal']);

        $rows = [];
        foreach ($soal as $i => $s) {
            $opsi = ['A', 'B', 'C', 'D'];
            if (! empty($s['pilihan_e'])) {
                $opsi[] = 'E';
            }
            if (! empty($ujianPeserta['acak_jawaban'])) {
                shuffle($opsi);
            }
            $rows[] = [
                'id_ujian_peserta' => $id,
                'id_soal'          => $s['id_soal'],
                'urutan'           => $i + 1,
                'urutan_opsi'      => implode('', $opsi),
            ];
        }

        if ($rows !== []) {
            $this->db->table('tb_ujian_soal')->insertBatch($rows);
        }
        $this->db->transComplete();

        return count($rows);
    }

    public function soalUjian(int $idUjianPeserta): array
    {
        return $this->db->table('tb_ujian_soal')
            ->select('tb_ujian_soal.id_ujian_soal, tb_ujian_soal.urutan, tb_ujian_soal.urutan_opsi,
                      tb_ujian_soal.jawaban_peserta, tb_ujian_soal.ragu_ragu,
                      tb_soal.pertanyaan, tb_soal.gambar, tb_soal.pilihan_a, tb_soal.pilihan_b,
                      tb_soal.pilihan_c, tb_soal.pilihan_d, tb_soal.pilihan_e')
            ->join('tb_soal', 'tb_soal.id_soal = tb_ujian_soal.id_soal')
            ->where('tb_ujian_soal.id_ujian_peserta', $idUjianPeserta)
            ->orderBy('tb_ujian_soal.urutan', 'ASC')
            ->get()->getResultArray();
    }

    public function simpanJawaban(int $idUjianSoal, ?string $jawaban, int $ragu = 0): bool
    {
        return (bool) $this->db->table('tb_ujian_soal')->where('id_ujian_soal', $idUjianSoal)->update([
            'jawaban_peserta' => $jawaban,
            'ragu_ragu'       => $ragu,
            'waktu_jawab'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function jawabanLengkap(int $idUjianPeserta): array
    {
        return $this->db->table('tb_ujian_soal')
            ->select('tb_ujian_soal.*, tb_soal.kunci_jawaban, tb_soal.bobot_nilai')
            ->join('tb_soal', 'tb_soal.id_soal = tb_ujian_soal.id_soal')
            ->where('tb_ujian_soal.id_ujian_peserta', $idUjianPeserta)
            ->orderBy('tb_ujian_soal.urutan', 'ASC')
            ->get()->getResultArray();
    }

    /** Tandai peserta mulai mengerjakan (hanya jika masih 'belum_login'). */
    public function tandaiMulai(int $idUjianPeserta): bool
    {
        $this->db->table('tb_ujian_peserta')
            ->where('id_ujian_peserta', $idUjianPeserta)
            ->where('status', 'belum_login')
            ->update(['status' => 'sedang_mengerjakan', 'waktu_mulai' => date('Y-m-d H:i:s')]);

        return $this->db->affectedRows() > 0;
    }

    /** Tandai peserta selesai (hanya jika belum selesai). True jika baru saja diubah. */
    public function tandaiSelesai(int $idUjianPeserta): bool
    {
        $this->db->table('tb_ujian_peserta')
            ->where('id_ujian_peserta', $idUjianPeserta)
            ->where('status !=', 'selesai')
            ->update(['status' => 'selesai', 'waktu_selesai' => date('Y-m-d H:i:s')]);

        return $this->db->affectedRows() > 0;
    }
}
