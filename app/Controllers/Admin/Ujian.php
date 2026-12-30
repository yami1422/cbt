<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\PegawaiModel;
use App\Models\UjianModel;

/** Jadwal ujian + pengelolaan peserta (token) per jadwal. */
class Ujian extends BaseController
{
    private UjianModel $ujian;

    public function __construct()
    {
        $this->ujian = new UjianModel();
    }

    public function index()
    {
        // Otomatis tandai "selesai" jadwal yang sudah lewat tanggal_selesai
        $this->ujian->autoSelesaikanKadaluarsa();

        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/ujian/index', [
            'title'   => 'Jadwal Ujian',
            'list'    => $this->ujian->daftarJadwal($keyword),
            'keyword' => $keyword,
        ]);
    }

    public function tambah()
    {
        return view('admin/ujian/form', [
            'title'         => 'Buat Jadwal Ujian',
            'ujian'         => null,
            'kategori_list' => (new KategoriModel())->aktif(),
        ]);
    }

    public function simpan()
    {
        $err = $this->validasi();
        if ($err) {
            return $this->backWithErrors($err);
        }

        $data = $this->dataUjian();
        $data['id_panitia'] = ($this->user['role'] ?? '') === 'panitia' ? $this->user['ref_id'] : null;
        $id = $this->ujian->insert($data, true);

        return redirect()->to('/admin/ujian/peserta/' . $id)
            ->with('success', 'Jadwal ujian berhasil dibuat. Silakan tambahkan peserta.');
    }

    public function edit(int $id)
    {
        $ujian = $this->ujian->find($id);
        if (! $ujian) {
            return redirect()->to('/admin/ujian')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        return view('admin/ujian/form', [
            'title'         => 'Edit Jadwal Ujian',
            'ujian'         => $ujian,
            'kategori_list' => (new KategoriModel())->cari(),
        ]);
    }

    public function update(int $id)
    {
        if (! $this->ujian->find($id)) {
            return redirect()->to('/admin/ujian')->with('error', 'Jadwal ujian tidak ditemukan.');
        }
        $err = $this->validasi();
        if ($err) {
            return $this->backWithErrors($err);
        }
        $this->ujian->update($id, $this->dataUjian());

        return redirect()->to('/admin/ujian')->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $this->ujian->delete($id);

        return redirect()->to('/admin/ujian')->with('success', 'Jadwal ujian beserta data pesertanya berhasil dihapus.');
    }

    // ------------------- peserta ujian -------------------

    public function peserta(int $idUjian)
    {
        $ujian = $this->ujian->find($idUjian);
        if (! $ujian) {
            return redirect()->to('/admin/ujian')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        $terdaftar   = $this->ujian->pesertaByUjian($idUjian);
        $idTerdaftar = array_map('intval', array_column($terdaftar, 'id_pegawai'));
        $belum       = array_values(array_filter(
            (new PegawaiModel())->cari(),
            static fn ($p) => ! in_array((int) $p['id_pegawai'], $idTerdaftar, true)
        ));

        return view('admin/ujian/peserta', [
            'title'             => 'Peserta Ujian',
            'ujian'             => $ujian,
            'peserta_terdaftar' => $terdaftar,
            'pegawai_belum'     => $belum,
        ]);
    }

    public function tambahPeserta(int $idUjian)
    {
        if (! $this->ujian->find($idUjian)) {
            return redirect()->to('/admin/ujian')->with('error', 'Jadwal ujian tidak ditemukan.');
        }

        $daftar = (array) $this->request->getPost('id_pegawai');
        if ($daftar === []) {
            return redirect()->to('/admin/ujian/peserta/' . $idUjian)->with('error', 'Pilih minimal satu pegawai.');
        }

        $jumlah = 0;
        foreach ($daftar as $idPegawai) {
            if ($this->ujian->tambahPeserta($idUjian, (int) $idPegawai)) {
                $jumlah++;
            }
        }

        return redirect()->to('/admin/ujian/peserta/' . $idUjian)
            ->with('success', "{$jumlah} peserta berhasil ditambahkan ke ujian.");
    }

    public function hapusPeserta(int $idUjianPeserta, int $idUjian)
    {
        $this->ujian->hapusPeserta($idUjianPeserta);

        return redirect()->to('/admin/ujian/peserta/' . $idUjian)->with('success', 'Peserta berhasil dihapus dari ujian.');
    }

    // ------------------- util -------------------

    /** @return list<string>|null daftar pesan error, atau null jika valid */
    private function validasi(): ?array
    {
        $ok = $this->validate([
            'nama_ujian'      => ['label' => 'Nama Ujian', 'rules' => 'required|max_length[150]'],
            'id_kategori'     => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[tb_kategori_tes.id_kategori]'],
            'tanggal_mulai'   => ['label' => 'Tanggal Mulai', 'rules' => 'required'],
            'tanggal_selesai' => ['label' => 'Tanggal Selesai', 'rules' => 'required'],
            'status'          => ['label' => 'Status', 'rules' => 'required|in_list[draft,aktif,selesai]'],
        ]);
        if (! $ok) {
            return array_values($this->validator->getErrors());
        }

        $mulai   = dt_local_to_sql($this->request->getPost('tanggal_mulai'));
        $selesai = dt_local_to_sql($this->request->getPost('tanggal_selesai'));
        if (! $mulai || ! $selesai) {
            return ['Format tanggal tidak valid.'];
        }
        if (strtotime($selesai) <= strtotime($mulai)) {
            return ['Tanggal selesai harus setelah tanggal mulai.'];
        }

        return null;
    }

    private function dataUjian(): array
    {
        return [
            'nama_ujian'      => trim((string) $this->request->getPost('nama_ujian')),
            'id_kategori'     => (int) $this->request->getPost('id_kategori'),
            'tanggal_mulai'   => dt_local_to_sql($this->request->getPost('tanggal_mulai')),
            'tanggal_selesai' => dt_local_to_sql($this->request->getPost('tanggal_selesai')),
            'status'          => $this->request->getPost('status'),
        ];
    }
}
