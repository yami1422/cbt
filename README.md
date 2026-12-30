# Aplikasi Computer Based Test (CBT) — CodeIgniter 4

Aplikasi ujian berbasis komputer multi-user (**Administrator, Panitia, Peserta/Pegawai**) dengan
**CodeIgniter 4.7**, **Bootstrap 5**, dan **MySQL/MariaDB (XAMPP)**.

> ✅ **Mendukung PHP 8.2, 8.3 (dan lebih baru).** CodeIgniter 4.7 mensyaratkan PHP ≥ 8.2.
> Paket ini **sudah menyertakan framework (`system/`)** — tidak perlu Composer.
> Telah diuji end-to-end (PHP 8.3 + MariaDB 10.11, via `php spark serve` dan Apache di subfolder).

---

## Fitur

| Modul | Keterangan |
|---|---|
| **Login multi-user** | Administrator, Panitia, Peserta; sesi aman, proteksi CSRF, hak akses per role |
| **Data Pegawai** | CRUD, pencarian, buat akun login otomatis (username = NIP), **password default / custom**, reset password |
| **Data Panitia** | CRUD + akun login (khusus Administrator), password default / custom, reset password |
| **Kategori Tes** | Durasi, jumlah soal tampil, passing grade, opsi **acak soal** & **acak pilihan jawaban** |
| **Data Soal** | Pilihan ganda A–E, upload gambar (JPG/PNG/GIF ≤ 2 MB), bobot nilai, level |
| **Jadwal Ujian** | Buat jadwal, daftarkan peserta, **token unik per peserta**; status **otomatis "Selesai"** setelah tanggal selesai lewat |
| **Halaman Ujian** | Input token → timer hitung mundur (dihitung server) → navigasi soal → tandai ragu-ragu → **auto-save jawaban (AJAX + retry)** → auto-submit saat waktu habis |
| **Hasil Ujian** | Rekap nilai, detail per soal, **cetak** (NIP + tanda tangan peserta & panitia), export Excel |
| **Laporan** | **Triwulan, Semester, Tahunan**: ringkasan, rekap per kategori, grafik tren bulanan, cetak, export Excel |

---

## Persyaratan

- **PHP 8.2 atau lebih baru** dengan ekstensi: `intl`, `mbstring`, `mysqli`, `curl`, `json`, `fileinfo`
- MySQL / MariaDB
- Apache dengan `mod_rewrite` (XAMPP sudah termasuk) — atau cukup `php spark serve` untuk uji coba

> ⚠️ **Pengguna XAMPP — WAJIB aktifkan ekstensi `intl`:**
> Buka XAMPP Control Panel → Apache **Config** → **PHP (php.ini)**, cari `;extension=intl`,
> **hapus tanda titik koma** menjadi `extension=intl`, simpan, lalu **Restart Apache**.
> (Tanpa ini CodeIgniter 4 menampilkan error *"The PHP Intl extension is required"*.)

---

## Instalasi di XAMPP (langkah demi langkah)

1. **Ekstrak** zip ini ke `C:\xampp\htdocs\` sehingga terbentuk `C:\xampp\htdocs\cbt_ci4\`
   (folder `app`, `public`, `system`, `writable`, `.env` berada langsung di dalam `cbt_ci4`).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel. Pastikan `extension=intl` aktif (lihat di atas).
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih file **`database.sql`** → **Go**.
   Ini membuat database `db_cbt`, seluruh tabel, akun contoh, dan 10 contoh soal.
4. Buka aplikasi: **`http://localhost/cbt_ci4/`**
   (alamat berubah otomatis menjadi `.../cbt_ci4/public/...` — itu normal).
5. Login dengan akun contoh di bawah.

> Mengubah pengaturan database? Edit file **`.env`** (baris `database.default.*`). Bawaannya: `root`, tanpa password, database `db_cbt`.

### Alternatif tanpa Apache (uji coba cepat)
```bash
php spark serve          # lalu buka http://localhost:8080
```

### Saran: VirtualHost (lebih rapi untuk penggunaan nyata)
Arahkan `DocumentRoot` ke folder **`public`**, contoh `C:/xampp/htdocs/cbt_ci4/public`. Alamat menjadi
`http://cbt.test/` tanpa `/public`. (Base URL tetap terdeteksi otomatis.)

---

## Akun contoh (password semua: `password123`)

| Role | Username |
|---|---|
| Administrator | `admin` |
| Panitia | `panitia1` |
| Peserta | `199001012015011001` (Ahmad Fauzi) |
| Peserta | `199203152018012002` (Siti Rahmawati) |

**Segera ganti password** akun contoh sebelum dipakai sungguhan (menu Data Pegawai / Data Panitia → Edit → *Reset password*).

---

## Alur penggunaan

1. **Admin** menyiapkan *Kategori Tes* dan *Data Soal* (bank soal), serta *Data Pegawai*.
2. **Admin/Panitia** membuat **Jadwal Ujian** (kategori, tanggal mulai–selesai, status **Aktif**),
   lalu klik ikon 👥 untuk **menambah peserta**. Sistem membuat **token** unik untuk tiap peserta — bagikan ke peserta.
3. **Peserta** login → **Kerjakan** → masukkan token → mengerjakan soal. Jawaban tersimpan otomatis.
   Saat waktu habis, jawaban dikumpulkan otomatis.
4. Nilai dihitung otomatis. Admin/Panitia melihat di **Hasil Ujian** dan **Laporan**; peserta melihat & mencetak hasilnya sendiri.

Aturan: ujian hanya dapat dimulai bila status jadwal **Aktif** dan waktu saat ini berada di antara tanggal mulai dan selesai.
Zona waktu aplikasi: **Asia/Jakarta** (`app/Config/App.php`).

---

## Status jadwal otomatis & cron (opsional)

Status jadwal **Aktif → Selesai** otomatis diperbarui setiap Dashboard / Jadwal Ujian dibuka. Untuk pembaruan berkala
tanpa menunggu ada yang membuka halaman, jadwalkan perintah berikut (Windows Task Scheduler / cron):
```bash
php spark ujian:selesaikan
```

---

## Sebelum dipakai sungguhan (production)

1. Di `.env` ubah `CI_ENVIRONMENT = production` (menyembunyikan detail error).
2. Ganti semua password akun contoh.
3. Pastikan folder `writable/` dan `public/uploads/` dapat ditulis oleh web server.
4. Backup database secara berkala.

Keamanan yang sudah diterapkan: CSRF pada semua request POST (termasuk auto-save), hapus data via POST (bukan link GET),
password bcrypt, regenerasi sesi saat login, verifikasi kepemilikan data peserta di server, validasi upload gambar (MIME),
folder `app/`, `system/`, `writable/`, `.env` tidak dapat diakses dari browser.

---

## Struktur folder

```
cbt_ci4/
├── app/
│   ├── Config/          Routes.php (rute), Filters.php, App.php, Security.php, ...
│   ├── Controllers/     Auth, Admin/*, Peserta/*
│   ├── Models/          UserModel, PegawaiModel, UjianModel, HasilModel, LaporanModel, ...
│   ├── Filters/         AuthFilter (login + hak akses per role)
│   ├── Helpers/         cbt_helper.php
│   ├── Commands/        SelesaikanUjian.php  (php spark ujian:selesaikan)
│   ├── Language/id/     Validation.php, Errors.php  (pesan Bahasa Indonesia)
│   └── Views/           layouts/, auth/, admin/, peserta/
├── public/              index.php, uploads/soal/  ← satu-satunya folder yang diakses web
├── system/              Framework CodeIgniter 4.7.6
├── writable/            log, session, cache
├── database.sql         Skema + data contoh
├── database_upgrade_dari_ci3.sql   (opsional, untuk yang sudah punya DB versi CI3)
└── .env                 Konfigurasi lingkungan
```

## Menggunakan database dari versi CodeIgniter 3
Jalankan `database_upgrade_dari_ci3.sql` sekali di phpMyAdmin. Data & password lama tetap berlaku.

---

## Pemecahan masalah

| Gejala | Solusi |
|---|---|
| *"The PHP Intl extension is required"* | Aktifkan `extension=intl` di php.ini lalu restart Apache |
| Halaman 404 pada semua menu | Pastikan `mod_rewrite` aktif dan `AllowOverride All` untuk htdocs (bawaan XAMPP sudah) |
| *"Unable to connect to the database"* | Pastikan MySQL berjalan, `database.sql` sudah di-import, cek `.env` |
| Jawaban/upload gagal disimpan | Beri izin tulis pada `writable/` dan `public/uploads/` |
| Waktu/jam tidak sesuai | Ubah `$appTimezone` di `app/Config/App.php` |
| Mau lihat detail error | Set `CI_ENVIRONMENT = development` di `.env`; log ada di `writable/logs/` |
