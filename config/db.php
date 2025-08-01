<?php
// config/db.php

// Konfigurasi koneksi database
$host     = "localhost";        // Host database
$username = "root";             // Username database
$password = "";                 // Password database
$database = "spk_karyawan";     // Nama database

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set charset ke UTF-8
$conn->set_charset("utf8");
?>
