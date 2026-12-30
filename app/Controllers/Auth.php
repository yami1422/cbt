<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(role_home((string) session()->get('role')));
        }

        return view('auth/login', ['title' => 'Login - Sistem CBT']);
    }

    public function prosesLogin(): RedirectResponse
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->to('/login')->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        $users = new UserModel();
        $user  = $users->where('username', $username)->where('status', 'aktif')->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->to('/login')->withInput()->with('error', 'Username atau password salah.');
        }

        // Cegah session fixation: ganti ID session setelah login berhasil
        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'role'      => $user['role'],
            'user'      => [
                'id_user'  => (int) $user['id_user'],
                'username' => $user['username'],
                'role'     => $user['role'],
                'ref_id'   => $user['ref_id'] !== null ? (int) $user['ref_id'] : null,
                'nama'     => $users->namaByRole($user['role'], $user['ref_id']),
            ],
        ]);

        $users->update($user['id_user'], ['last_login' => date('Y-m-d H:i:s')]);

        return redirect()->to(role_home($user['role']));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
