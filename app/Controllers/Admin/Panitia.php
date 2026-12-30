<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PanitiaModel;
use App\Models\UserModel;

/** Khusus role administrator (dijaga oleh filter route auth:administrator). */
class Panitia extends BaseController
{
    private PanitiaModel $panitia;

    public function __construct()
    {
        $this->panitia = new PanitiaModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/panitia/index', [
            'title'   => 'Data Panitia',
            'list'    => $this->panitia->cari($keyword),
            'keyword' => $keyword,
        ]);
    }

    public function tambah()
    {
        return view('admin/panitia/form', ['title' => 'Tambah Panitia', 'panitia' => null]);
    }

    public function simpan()
    {
        $rules = [
            'nama_panitia' => ['label' => 'Nama Panitia', 'rules' => 'required|max_length[100]'],
            'username'     => ['label' => 'Username', 'rules' => 'required|max_length[50]|is_unique[tb_users.username]'],
            'email'        => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
        ];
        if ($this->request->getPost('password_option') === 'custom') {
            $rules['custom_password'] = ['label' => 'Password Custom', 'rules' => 'required|min_length[6]'];
        }
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $db = db_connect();
        $db->transStart();
        $idPanitia = $this->panitia->insert($this->dataPanitia(), true);
        (new UserModel())->insert([
            'username' => trim((string) $this->request->getPost('username')),
            'password' => password_hash($this->resolvePassword(), PASSWORD_DEFAULT),
            'role'     => 'panitia',
            'ref_id'   => $idPanitia,
            'status'   => 'aktif',
        ]);
        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->backWithErrors('Gagal menyimpan data panitia.');
        }

        $pesan = 'Data panitia berhasil ditambahkan. ' . ($this->request->getPost('password_option') === 'custom'
            ? 'Password sesuai yang Anda tentukan.'
            : 'Password default: password123.');

        return redirect()->to('/admin/panitia')->with('success', $pesan);
    }

    public function edit(int $id)
    {
        $panitia = $this->panitia->find($id);
        if (! $panitia) {
            return redirect()->to('/admin/panitia')->with('error', 'Data panitia tidak ditemukan.');
        }

        return view('admin/panitia/form', ['title' => 'Edit Panitia', 'panitia' => $panitia]);
    }

    public function update(int $id)
    {
        if (! $this->panitia->find($id)) {
            return redirect()->to('/admin/panitia')->with('error', 'Data panitia tidak ditemukan.');
        }

        $reset = (bool) $this->request->getPost('reset_password');
        $rules = [
            'nama_panitia' => ['label' => 'Nama Panitia', 'rules' => 'required|max_length[100]'],
            'email'        => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[100]'],
        ];
        if ($reset && $this->request->getPost('password_option') === 'custom') {
            $rules['custom_password'] = ['label' => 'Password Baru', 'rules' => 'required|min_length[6]'];
        }
        if (! $this->validate($rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $this->panitia->update($id, $this->dataPanitia());

        $pesan = 'Data panitia berhasil diperbarui.';
        if ($reset) {
            $users = new UserModel();
            $akun  = $users->where('ref_id', $id)->where('role', 'panitia')->first();
            if ($akun) {
                $users->update($akun['id_user'], ['password' => password_hash($this->resolvePassword(), PASSWORD_DEFAULT)]);
                $pesan .= $this->request->getPost('password_option') === 'custom'
                    ? ' Password akun direset sesuai yang Anda tentukan.'
                    : ' Password akun direset ke default (password123).';
            } else {
                $pesan .= ' Namun akun login panitia ini tidak ditemukan, sehingga password tidak diubah.';
            }
        }

        return redirect()->to('/admin/panitia')->with('success', $pesan);
    }

    public function hapus(int $id)
    {
        $db = db_connect();
        $db->transStart();
        (new UserModel())->where('ref_id', $id)->where('role', 'panitia')->delete();
        $this->panitia->delete($id);
        $db->transComplete();

        return redirect()->to('/admin/panitia')->with(
            $db->transStatus() ? 'success' : 'error',
            $db->transStatus() ? 'Data panitia berhasil dihapus.' : 'Gagal menghapus data panitia.'
        );
    }

    private function dataPanitia(): array
    {
        return [
            'nip'          => trim((string) $this->request->getPost('nip')) ?: null,
            'nama_panitia' => trim((string) $this->request->getPost('nama_panitia')),
            'jabatan'      => trim((string) $this->request->getPost('jabatan')) ?: null,
            'email'        => trim((string) $this->request->getPost('email')) ?: null,
            'no_hp'        => trim((string) $this->request->getPost('no_hp')) ?: null,
        ];
    }
}
