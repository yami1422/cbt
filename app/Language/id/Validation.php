<?php

declare(strict_types=1);

// Pesan validasi dalam Bahasa Indonesia
return [
    // Core Messages
    'noRuleSets'      => 'Tidak ada rule validasi yang ditentukan pada konfigurasi Validation.',
    'ruleNotFound'    => '"{0}" bukan rule validasi yang valid.',
    'groupNotFound'   => '"{0}" bukan grup rule validasi.',
    'groupNotArray'   => 'Grup rule "{0}" harus berupa array.',
    'invalidTemplate' => '"{0}" bukan template Validation yang valid.',

    // Rule Messages
    'alpha'                 => 'Isian {field} hanya boleh berisi huruf.',
    'alpha_dash'            => 'Isian {field} hanya boleh berisi huruf, angka, garis bawah, dan tanda hubung.',
    'alpha_numeric'         => 'Isian {field} hanya boleh berisi huruf dan angka.',
    'alpha_numeric_punct'   => 'Isian {field} hanya boleh berisi huruf, angka, spasi, dan karakter ~ ! # $ % & * - _ + = | : .',
    'alpha_numeric_space'   => 'Isian {field} hanya boleh berisi huruf, angka, dan spasi.',
    'alpha_space'           => 'Isian {field} hanya boleh berisi huruf dan spasi.',
    'decimal'               => 'Isian {field} harus berupa angka desimal.',
    'differs'               => 'Isian {field} harus berbeda dengan isian {param}.',
    'equals'                => 'Isian {field} harus persis: {param}.',
    'exact_length'          => 'Isian {field} harus tepat {param} karakter.',
    'field_exists'          => 'Isian {field} harus ada.',
    'greater_than'          => 'Isian {field} harus berupa angka lebih dari {param}.',
    'greater_than_equal_to' => 'Isian {field} harus berupa angka lebih dari atau sama dengan {param}.',
    'hex'                   => 'Isian {field} hanya boleh berisi karakter heksadesimal.',
    'in_list'               => 'Isian {field} harus salah satu dari: {param}.',
    'integer'               => 'Isian {field} harus berupa bilangan bulat.',
    'is_natural'            => 'Isian {field} hanya boleh berisi angka.',
    'is_natural_no_zero'    => 'Isian {field} hanya boleh berisi angka dan harus lebih dari nol.',
    'is_not_unique'         => 'Isian {field} harus berisi nilai yang sudah ada di database.',
    'is_unique'             => 'Isian {field} sudah pernah digunakan, silakan gunakan yang lain.',
    'less_than'             => 'Isian {field} harus berupa angka kurang dari {param}.',
    'less_than_equal_to'    => 'Isian {field} harus berupa angka kurang dari atau sama dengan {param}.',
    'matches'               => 'Isian {field} tidak sama dengan isian {param}.',
    'max_length'            => 'Isian {field} maksimal {param} karakter.',
    'min_length'            => 'Isian {field} minimal {param} karakter.',
    'not_equals'            => 'Isian {field} tidak boleh: {param}.',
    'not_in_list'           => 'Isian {field} tidak boleh salah satu dari: {param}.',
    'numeric'               => 'Isian {field} hanya boleh berisi angka.',
    'regex_match'           => 'Format isian {field} tidak sesuai.',
    'required'              => 'Isian {field} wajib diisi.',
    'required_with'         => 'Isian {field} wajib diisi jika {param} diisi.',
    'required_without'      => 'Isian {field} wajib diisi jika {param} tidak diisi.',
    'string'                => 'Isian {field} harus berupa teks yang valid.',
    'timezone'              => 'Isian {field} harus berupa zona waktu yang valid.',
    'valid_base64'          => 'Isian {field} harus berupa string base64 yang valid.',
    'valid_email'           => 'Isian {field} harus berupa alamat email yang valid.',
    'valid_emails'          => 'Isian {field} harus berisi alamat-alamat email yang valid.',
    'valid_ip'              => 'Isian {field} harus berisi alamat IP yang valid.',
    'valid_url'             => 'Isian {field} harus berupa URL yang valid.',
    'valid_url_strict'      => 'Isian {field} harus berupa URL yang valid.',
    'valid_date'            => 'Isian {field} harus berupa tanggal yang valid.',
    'valid_json'            => 'Isian {field} harus berupa JSON yang valid.',

    // Credit Cards
    'valid_cc_number' => '{field} bukan nomor kartu kredit yang valid.',

    // Files
    'uploaded' => '{field} bukan file hasil upload yang valid.',
    'max_size' => 'Ukuran file {field} terlalu besar.',
    'is_image' => '{field} bukan file gambar yang valid.',
    'mime_in'  => 'Tipe file {field} tidak diizinkan.',
    'ext_in'   => 'Ekstensi file {field} tidak diizinkan.',
    'max_dims' => '{field} bukan gambar, atau dimensinya terlalu besar.',
    'min_dims' => '{field} bukan gambar, atau dimensinya terlalu kecil.',
];
