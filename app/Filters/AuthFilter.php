<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter autentikasi & otorisasi berbasis role.
 *
 * Contoh pemakaian pada route:
 *   ['filter' => 'auth:administrator,panitia']
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Jika route membatasi role tertentu, pastikan role user termasuk di dalamnya
        if (! empty($arguments) && ! in_array($session->get('role'), $arguments, true)) {
            return redirect()->to(role_home((string) $session->get('role')))
                ->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak ada proses setelah request
    }
}
