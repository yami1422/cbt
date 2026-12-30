<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\SoalModel;

class Soal extends BaseController
{
    private const MIME_GAMBAR = ['image/jpeg', 'image/png', 'image/gif'];
    private const MAKS_KB     = 2048;

    private SoalModel $soal;

    public function __construct()
    {
        $this->soal = new SoalModel();
    }

    public function index()
    {
        $idKategori = (int) $this->request->getGet('kategori');
        $keyword    = trim((string) $this->request->getGet('q'));

        return view('admin/soal/index', [
            'title'             => 'Data Soal',
            'list'              => $this->soal->daftar($idKategori ?: null, $keyword),
            'kategori_list'     => (new KategoriModel())->cari(),
            'selected_kategori' => $idKategori,
            'keyword'           => $keyword,
        ]);
    }

    public function tambah()
    {
        return view('admin/soal/form', [
            'title'         => 'Tambah Soal',
            'soal'          => null,
            'kategori_list' => (new KategoriModel())->aktif(),
        ]);
    }

    public function simpan()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        [$gambar, $errUpload] = $this->prosesUpload(null);
        if ($errUpload) {
            return $this->backWithErrors($errUpload);
        }

        $data = $this->dataSoal();
        $data['gambar'] = $gambar;
        $this->soal->insert($data);

        return redirect()->to('/admin/soal')->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $soal = $this->soal->find($id);
        if (! $soal) {
            return redirect()->to('/admin/soal')->with('error', 'Soal tidak ditemukan.');
        }

        return view('admin/soal/form', [
            'title'         => 'Edit Soal',
            'soal'          => $soal,
            'kategori_list' => (new KategoriModel())->aktif(),
        ]);
    }

    public function update(int $id)
    {
        $soal = $this->soal->find($id);
        if (! $soal) {
            return redirect()->to('/admin/soal')->with('error', 'Soal tidak ditemukan.');
        }
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        [$gambar, $errUpload] = $this->prosesUpload($soal['gambar']);
        if ($errUpload) {
            return $this->backWithErrors($errUpload);
        }

        $data = $this->dataSoal();
        if ($this->request->getPost('hapus_gambar') && ! $this->request->getFile('gambar')?->isValid()) {
            $this->hapusFile($soal['gambar']);
            $gambar = null;
        }
        $data['gambar'] = $gambar;
        $this->soal->update($id, $data);

        return redirect()->to('/admin/soal')->with('success', 'Soal berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $soal = $this->soal->find($id);
        try {
            $this->soal->delete($id);
        } catch (\Throwable $e) {
            return redirect()->to('/admin/soal')->with('error', 'Soal tidak bisa dihapus karena sudah pernah dipakai pada ujian peserta.');
        }
        if ($soal) {
            $this->hapusFile($soal['gambar']);
        }

        return redirect()->to('/admin/soal')->with('success', 'Soal berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'id_kategori'   => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[tb_kategori_tes.id_kategori]'],
            'pertanyaan'    => ['label' => 'Pertanyaan', 'rules' => 'required'],
            'pilihan_a'     => ['label' => 'Pilihan A', 'rules' => 'required'],
            'pilihan_b'     => ['label' => 'Pilihan B', 'rules' => 'required'],
            'pilihan_c'     => ['label' => 'Pilihan C', 'rules' => 'required'],
            'pilihan_d'     => ['label' => 'Pilihan D', 'rules' => 'required'],
            'kunci_jawaban' => ['label' => 'Kunci Jawaban', 'rules' => 'required|in_list[A,B,C,D,E]'],
            'bobot_nilai'   => ['label' => 'Bobot Nilai', 'rules' => 'permit_empty|is_natural_no_zero'],
            'level_soal'    => ['label' => 'Level Soal', 'rules' => 'permit_empty|in_list[mudah,sedang,sulit]'],
        ];
    }

    private function dataSoal(): array
    {
        $post = $this->request->getPost();
        $e    = trim((string) ($post['pilihan_e'] ?? ''));

        return [
            'id_kategori'   => (int) $post['id_kategori'],
            'pertanyaan'    => trim((string) $post['pertanyaan']),
            'pilihan_a'     => trim((string) $post['pilihan_a']),
            'pilihan_b'     => trim((string) $post['pilihan_b']),
            'pilihan_c'     => trim((string) $post['pilihan_c']),
            'pilihan_d'     => trim((string) $post['pilihan_d']),
            'pilihan_e'     => $e !== '' ? $e : null,
            'kunci_jawaban' => $post['kunci_jawaban'],
            'bobot_nilai'   => (int) ($post['bobot_nilai'] ?? 0) ?: 5,
            'level_soal'    => $post['level_soal'] ?: 'sedang',
        ];
    }

    /**
     * Proses upload gambar soal (opsional).
     *
     * @return array{0: ?string, 1: ?string} [nama file untuk disimpan, pesan error]
     */
    private function prosesUpload(?string $gambarLama): array
    {
        $file = $this->request->getFile('gambar');
        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return [$gambarLama, null];
        }
        if (! $file->isValid()) {
            return [$gambarLama, 'Upload gambar gagal: ' . $file->getErrorString()];
        }
        if ($file->getSizeByUnit('kb') > self::MAKS_KB) {
            return [$gambarLama, 'Ukuran gambar maksimal 2 MB.'];
        }
        if (! in_array($file->getMimeType(), self::MIME_GAMBAR, true)) {
            return [$gambarLama, 'Format gambar harus JPG, PNG, atau GIF.'];
        }

        $nama = $file->getRandomName();
        $file->move(FCPATH . 'uploads/soal', $nama);
        $this->hapusFile($gambarLama);

        return [$nama, null];
    }

    private function hapusFile(?string $nama): void
    {
        if ($nama && is_file(FCPATH . 'uploads/soal/' . $nama)) {
            @unlink(FCPATH . 'uploads/soal/' . $nama);
        }
    }
}
