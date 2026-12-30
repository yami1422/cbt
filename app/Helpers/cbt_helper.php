<?php

/**
 * Helper aplikasi CBT (otomatis dimuat lewat Config\Autoload::$helpers).
 */

if (! function_exists('current_user')) {
    /**
     * Data user yang sedang login (atau array kosong jika belum login).
     *
     * @return array{id_user?:int,username?:string,role?:string,ref_id?:int|null,nama?:string}
     */
    function current_user(): array
    {
        $user = session()->get('user');

        return is_array($user) ? $user : [];
    }
}

if (! function_exists('role_home')) {
    /** URL halaman utama untuk masing-masing role. */
    function role_home(string $role): string
    {
        return $role === 'peserta' ? '/peserta' : '/admin';
    }
}

if (! function_exists('tgl_indo')) {
    /** Format tanggal: 31-12-2026 23:59 (atau '-' jika kosong). */
    function tgl_indo(?string $datetime, bool $withTime = true): string
    {
        if (empty($datetime)) {
            return '-';
        }
        $ts = strtotime($datetime);

        return $ts ? date($withTime ? 'd-m-Y H:i' : 'd-m-Y', $ts) : '-';
    }
}

if (! function_exists('label_status_ujian')) {
    /** Kelas badge Bootstrap untuk status jadwal ujian. */
    function badge_status_ujian(string $status): string
    {
        return match ($status) {
            'aktif'   => 'success',
            'selesai' => 'secondary',
            default   => 'warning',
        };
    }
}

if (! function_exists('dt_local_to_sql')) {
    /** Ubah nilai input datetime-local (2026-01-31T08:00) menjadi format DATETIME MySQL. */
    function dt_local_to_sql(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }
        $ts = strtotime(str_replace('T', ' ', $value));

        return $ts ? date('Y-m-d H:i:s', $ts) : null;
    }
}

if (! function_exists('tombol_hapus')) {
    /** Tombol hapus berupa form POST (dengan token CSRF) + konfirmasi JavaScript. */
    function tombol_hapus(string $url, string $konfirmasi = 'Hapus data ini?'): string
    {
        return '<form method="post" action="' . esc($url, 'attr') . '" class="d-inline" onsubmit="return confirm(\''
            . esc($konfirmasi, 'js') . '\')">' . csrf_field()
            . '<button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>';
    }
}
