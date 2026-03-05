<?php

require_once __DIR__ . '/Database.php';

// Inisialisasi koneksi global agar kode lama tetap berjalan
$db = new Database();
$koneksi = $db->getConnection();

if (!$koneksi) {
    die('Koneksi Gagal: ' . mysqli_connect_error());
}
