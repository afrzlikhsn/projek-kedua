<?php
// koneksi.php
// ubah sesuai credential Anda
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // biasanya empty pada XAMPP
define('DB_NAME', 'afrizal'); // ganti dengan nama database anda

// membuat koneksi mysqli
$koneksi = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// cek koneksi
if ($koneksi->connect_errno) {
    die("Koneksi gagal: (" . $koneksi->connect_errno . ") " . $koneksi->connect_error);
}

// set charset agar tampil benar
$koneksi->set_charset("utf8mb4");
