<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PegawaiModel;
use App\Models\UserModel;

class Pegawai extends BaseController
{
    private PegawaiModel $pegawai;

    public function __construct()
    {
        $this->pegawai = new PegawaiModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/pegawai/index', [
            'title'   => 'Data Pegawai',
            'list'    => $this->pegawai->cari($keyword),
            'keyword' => $keyword,
        ]);
    }

    public function tambah()
    {
        return view('admin/pegawai/form', ['title' => 'Tambah Pegawai', 'pegawai' => null]);
    }

    public function simpan()
    {
        $buatAkun = (bool) $this->request->getPost('buat_akun');
        $rules    = [
            'nip'           => ['label' => 'NIP', 'rules' => 'required|max_length[30]|is_unique[tb_pegawai.nip]'],
            'nama_pegawai'  => ['label' => 'Nama Pegawai', 'rules' => 'required|max_length[100]'],
            'jenis_kelamin' => ['label' => 'Jenis Kelamin', 'rules' => 'required|in_list[L,P]'],
            'email'         => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
        ];
        if ($buatAkun && $this->request->getPost('password_option') === 'custom') {
            $rules['custom_password'] = ['label' => 'Password Custom', 'rules' => 'required|min_length[6]'];
        }

        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $nip   = trim((string) $this->request->getPost('nip'));
        $users = new UserModel();

        if ($buatAkun && $users->where('username', $nip)->first()) {
            return $this->backWithErrors('Username (NIP) tersebut sudah dipakai oleh akun lain.');
        }

        $db = db_connect();
        $db->transStart();

        $idPegawai = $this->pegawai->insert($this->dataPegawai($nip), true);

        if ($buatAkun) {
            $users->insert([
                'username' => $nip,
                'password' => password_hash($this->resolvePassword(), PASSWORD_DEFAULT),
                'role'     => 'peserta',
                'ref_id'   => $idPegawai,
                'status'   => 'aktif',
            ]);
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->backWithErrors('Gagal menyimpan data pegawai.');
        }

        $pesan = 'Data pegawai berhasil ditambahkan.';
        if ($buatAkun) {
            $pesan .= $this->request->getPost('password_option') === 'custom'
                ? ' Akun login dibuat dengan password sesuai yang Anda tentukan.'
                : ' Akun login dibuat dengan password default: password123.';
        }

        return redirect()->to('/admin/pegawai')->with('success', $pesan);
    }

    public function edit(int $id)
    {
        $pegawai = $this->pegawai->find($id);
        if (! $pegawai) {
            return redirect()->to('/admin/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('admin/pegawai/form', ['title' => 'Edit Pegawai', 'pegawai' => $pegawai]);
    }

    public function update(int $id)
    {
        $pegawai = $this->pegawai->find($id);
        if (! $pegawai) {
            return redirect()->to('/admin/pegawai')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $reset = (bool) $this->request->getPost('reset_password');
        $rules = [
            'nama_pegawai'  => ['label' => 'Nama Pegawai', 'rules' => 'required|max_length[100]'],
            'jenis_kelamin' => ['label' => 'Jenis Kelamin', 'rules' => 'required|in_list[L,P]'],
            'email'         => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
        ];
        if ($reset && $this->request->getPost('password_option') === 'custom') {
            $rules['custom_password'] = ['label' => 'Password Baru', 'rules' => 'required|min_length[6]'];
        }
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        // NIP tidak diubah (dipakai sebagai username login)
        $this->pegawai->update($id, $this->dataPegawai(null));

        $pesan = 'Data pegawai berhasil diperbarui.';
        if ($reset) {
            $users = new UserModel();
            $akun  = $users->where('ref_id', $id)->where('role', 'peserta')->first();
            if ($akun) {
                $users->update($akun['id_user'], ['password' => password_hash($this->resolvePassword(), PASSWORD_DEFAULT)]);
                $pesan .= $this->request->getPost('password_option') === 'custom'
                    ? ' Password akun direset sesuai yang Anda tentukan.'
                    : ' Password akun direset ke default (password123).';
            } else {
                $pesan .= ' Namun pegawai ini belum punya akun login, sehingga password tidak diubah.';
            }
        }

        return redirect()->to('/admin/pegawai')->with('success', $pesan);
    }

    public function hapus(int $id)
    {
        $db = db_connect();
        $db->transStart();
        (new UserModel())->where('ref_id', $id)->where('role', 'peserta')->delete();
        $this->pegawai->delete($id);
        $db->transComplete();

        return redirect()->to('/admin/pegawai')->with(
            $db->transStatus() ? 'success' : 'error',
            $db->transStatus() ? 'Data pegawai berhasil dihapus.' : 'Gagal menghapus data pegawai.'
        );
    }

    private function dataPegawai(?string $nip): array
    {
        $data = [
            'nama_pegawai'  => trim((string) $this->request->getPost('nama_pegawai')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'jabatan'       => trim((string) $this->request->getPost('jabatan')) ?: null,
            'unit_kerja'    => trim((string) $this->request->getPost('unit_kerja')) ?: null,
            'email'         => trim((string) $this->request->getPost('email')) ?: null,
            'no_hp'         => trim((string) $this->request->getPost('no_hp')) ?: null,
            'alamat'        => trim((string) $this->request->getPost('alamat')) ?: null,
        ];
        if ($nip !== null) {
            $data['nip'] = $nip;
        }

        return $data;
    }
}
