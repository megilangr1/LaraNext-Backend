<?php

namespace App\Helpers;

class MessageCode
{
  public static $messageCode = [
    // Basic Response
    // Success
    '100' => 'Success !',
    '101' => 'Failed !',

    '200' => 'Data Found !',
    '201' => 'Data Create Successful !',
    '202' => 'Data Update Successful !',
    '203' => 'Data Delete Successful !',

    // Error
    '400' => 'Error Bad Request !',
    '401' => 'Unauthorized !',
    '403' => 'Forbidden !',
    '404' => 'Not Found !',
    '405' => 'Method Not Allowed !',

    // Server Error
    '500' => 'Internal Server Error !',

    // Custom Message
    'V400' => 'Input / Data Tidak Valid, Silahkan Periksa Ulang Formulir !',

    // Auth
    'AUTH200' => 'Login Berhasil !',
    'AUTH201' => 'Informasi Sesi Login di-Dapatkan !',
    'AUTH202' => 'Logout Berhasil !',

    // User
    'USER200' => 'Daftar Data Pengguna di-Temukan !',   // Index
    'USER201' => 'Data Pengguna Berhasil di-Buat !',    // Store
    'USER202' => 'Data Pengguna di-Temukan !',          // Show
    'USER404' => 'Data Pengguna Tidak di-Temukan !',    // Show
    'USER203' => 'Data Pengguna di-Simpan !',           // Update
    'USER204' => 'Data Pengguna di-Hapus !',            // Delete
    'USER205' => 'Hak Akses Pengguna di-Perbaharui !',  // Roles - Permissions

    // Master Data - Kecamatan
    'KECAMATAN200' => 'Daftar Data Kecamatan di-Temukan !',
    'KECAMATAN201' => 'Data Kecamatan Berhasil di-Buat !',
    'KECAMATAN202' => 'Data Kecamatan di-Temukan !',
    'KECAMATAN203' => 'Data Kecamatan di-Simpan !',
    'KECAMATAN204' => 'Data Kecamatan di-Hapus !',

    // Master Data - Kelurahan
    'KELURAHAN200' => 'Daftar Data Kelurahan di-Temukan !',
    'KELURAHAN201' => 'Data Kelurahan Berhasil di-Buat !',
    'KELURAHAN202' => 'Data Kelurahan di-Temukan !',
    'KELURAHAN203' => 'Data Kelurahan di-Simpan !',
    'KELURAHAN204' => 'Data Kelurahan di-Hapus !',

  ];
}
