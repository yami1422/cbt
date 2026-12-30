<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ===================== AUTH =====================
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');

// ===================== ADMIN & PANITIA =====================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:administrator,panitia'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    // Data Pegawai
    $routes->get('pegawai', 'Pegawai::index');
    $routes->get('pegawai/tambah', 'Pegawai::tambah');
    $routes->post('pegawai/simpan', 'Pegawai::simpan');
    $routes->get('pegawai/edit/(:num)', 'Pegawai::edit/$1');
    $routes->post('pegawai/update/(:num)', 'Pegawai::update/$1');
    $routes->post('pegawai/hapus/(:num)', 'Pegawai::hapus/$1');

    // Kategori Tes
    $routes->get('kategori', 'Kategori::index');
    $routes->get('kategori/tambah', 'Kategori::tambah');
    $routes->post('kategori/simpan', 'Kategori::simpan');
    $routes->get('kategori/edit/(:num)', 'Kategori::edit/$1');
    $routes->post('kategori/update/(:num)', 'Kategori::update/$1');
    $routes->post('kategori/hapus/(:num)', 'Kategori::hapus/$1');

    // Data Soal
    $routes->get('soal', 'Soal::index');
    $routes->get('soal/tambah', 'Soal::tambah');
    $routes->post('soal/simpan', 'Soal::simpan');
    $routes->get('soal/edit/(:num)', 'Soal::edit/$1');
    $routes->post('soal/update/(:num)', 'Soal::update/$1');
    $routes->post('soal/hapus/(:num)', 'Soal::hapus/$1');

    // Jadwal Ujian & Peserta Ujian
    $routes->get('ujian', 'Ujian::index');
    $routes->get('ujian/tambah', 'Ujian::tambah');
    $routes->post('ujian/simpan', 'Ujian::simpan');
    $routes->get('ujian/edit/(:num)', 'Ujian::edit/$1');
    $routes->post('ujian/update/(:num)', 'Ujian::update/$1');
    $routes->post('ujian/hapus/(:num)', 'Ujian::hapus/$1');
    $routes->get('ujian/peserta/(:num)', 'Ujian::peserta/$1');
    $routes->post('ujian/tambah-peserta/(:num)', 'Ujian::tambahPeserta/$1');
    $routes->post('ujian/hapus-peserta/(:num)/(:num)', 'Ujian::hapusPeserta/$1/$2');

    // Hasil Ujian
    $routes->get('hasil', 'Hasil::index');
    $routes->get('hasil/detail/(:num)', 'Hasil::detail/$1');
    $routes->get('hasil/export-excel', 'Hasil::exportExcel');

    // Laporan Triwulan / Semester / Tahunan
    $routes->get('laporan', 'Laporan::index');
    $routes->get('laporan/export-excel', 'Laporan::exportExcel');
});

// ===================== KHUSUS ADMINISTRATOR (Data Panitia) =====================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'auth:administrator'], static function ($routes) {
    $routes->get('panitia', 'Panitia::index');
    $routes->get('panitia/tambah', 'Panitia::tambah');
    $routes->post('panitia/simpan', 'Panitia::simpan');
    $routes->get('panitia/edit/(:num)', 'Panitia::edit/$1');
    $routes->post('panitia/update/(:num)', 'Panitia::update/$1');
    $routes->post('panitia/hapus/(:num)', 'Panitia::hapus/$1');
});

// ===================== PESERTA =====================
$routes->group('peserta', ['namespace' => 'App\Controllers\Peserta', 'filter' => 'auth:peserta'], static function ($routes) {
    $routes->get('/', 'Dashboard::index');

    $routes->get('ujian/(:num)', 'Ujian::index/$1');                 // halaman input token
    $routes->post('ujian/mulai', 'Ujian::mulai');                    // verifikasi token
    $routes->get('ujian/kerjakan/(:num)', 'Ujian::kerjakan/$1');     // halaman soal
    $routes->post('ujian/simpan-jawaban', 'Ujian::simpanJawaban');   // AJAX auto-save
    $routes->post('ujian/selesai', 'Ujian::selesai');                // kumpulkan jawaban
    $routes->get('ujian/hasil/(:num)', 'Ujian::hasil/$1');           // hasil + cetak
});
