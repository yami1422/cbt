<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController: fungsi bersama untuk seluruh controller aplikasi CBT.
 */
abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    /** Data user yang sedang login (lihat helper current_user()). */
    protected array $user = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->user = current_user();
    }

    /** Kembali ke halaman sebelumnya membawa input lama + pesan error (sudah di-escape). */
    protected function backWithErrors(array|string $errors): RedirectResponse
    {
        $errors  = (array) $errors;
        $message = implode('<br>', array_map(static fn ($e) => esc((string) $e), $errors));

        return redirect()->back()->withInput()->with('error', $message);
    }

    /** Password akhir berdasarkan pilihan "default" atau "custom" pada form. */
    protected function resolvePassword(): string
    {
        if ($this->request->getPost('password_option') === 'custom') {
            $custom = trim((string) $this->request->getPost('custom_password'));
            if ($custom !== '') {
                return $custom;
            }
        }

        return 'password123';
    }

    /** Respons file "Excel" (tabel HTML) agar bisa dibuka langsung di Microsoft Excel. */
    protected function excelResponse(string $filename, string $judul, array $header, array $rows): ResponseInterface
    {
        $html  = '<html><head><meta charset="utf-8"></head><body>';
        $html .= '<h3>' . esc($judul) . '</h3><table border="1"><tr>';
        foreach ($header as $h) {
            $html .= '<th style="background:#e5e7eb">' . esc($h) . '</th>';
        }
        $html .= '</tr>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                // mso-number-format: paksa teks agar NIP panjang tidak menjadi notasi ilmiah di Excel
                $html .= '<td style="mso-number-format:\'\\@\'">' . esc((string) $cell) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table></body></html>';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($html);
    }
}
