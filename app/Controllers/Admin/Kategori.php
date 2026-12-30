<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class Kategori extends BaseController
{
    private KategoriModel $kategori;

    public function __construct()
    {
        $this->kategori = new KategoriModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/kategori/index', [
            'title'   => 'Data Kategori Tes',
            'list'    => $this->kategori->cari($keyword),
            'keyword' => $keyword,
        ]);
    }

    public function tambah()
    {
        return view('admin/kategori/form', ['title' => 'Tambah Kategori Tes', 'kategori' => null]);
    }

    public function simpan()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $this->kategori->insert($this->dataKategori());

        return redirect()->to('/admin/kategori')->with('success', 'Kategori tes berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kategori = $this->kategori->find($id);
        if (! $kategori) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }

        return view('admin/kategori/form', ['title' => 'Edit Kategori Tes', 'kategori' => $kategori]);
    }

    public function update(int $id)
    {
        if (! $this->kategori->find($id)) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak ditemukan.');
        }
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        $this->kategori->update($id, $this->dataKategori());

        return redirect()->to('/admin/kategori')->with('success', 'Kategori tes berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        try {
            $this->kategori->delete($id);
        } catch (\Throwable $e) {
            // Kategori yang sudah dipakai jadwal ujian tidak bisa dihapus (foreign key)
            return redirect()->to('/admin/kategori')->with(
                'error',
                'Kategori tidak bisa dihapus karena sudah dipakai pada jadwal ujian.'
            );
        }

        return redirect()->to('/admin/kategori')->with('success', 'Kategori tes beserta soalnya berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama_kategori'      => ['label' => 'Nama Kategori', 'rules' => 'required|max_length[100]'],
            'durasi_menit'       => ['label' => 'Durasi', 'rules' => 'required|is_natural_no_zero'],
            'jumlah_soal_tampil' => ['label' => 'Jumlah Soal', 'rules' => 'required|is_natural_no_zero'],
            'passing_grade'      => ['label' => 'Passing Grade', 'rules' => 'required|is_natural|less_than_equal_to[100]'],
            'status'             => ['label' => 'Status', 'rules' => 'required|in_list[aktif,nonaktif]'],
        ];
    }

    private function dataKategori(): array
    {
        return [
            'nama_kategori'      => trim((string) $this->request->getPost('nama_kategori')),
            'deskripsi'          => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'durasi_menit'       => (int) $this->request->getPost('durasi_menit'),
            'jumlah_soal_tampil' => (int) $this->request->getPost('jumlah_soal_tampil'),
            'passing_grade'      => (int) $this->request->getPost('passing_grade'),
            'acak_soal'          => $this->request->getPost('acak_soal') ? 1 : 0,
            'acak_jawaban'       => $this->request->getPost('acak_jawaban') ? 1 : 0,
            'status'             => $this->request->getPost('status'),
        ];
    }
}
