<?php
// Koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'kkn_nirmalasara';

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');
