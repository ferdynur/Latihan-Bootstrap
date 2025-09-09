<?php
$servername = "localhost"; // server
$username   = "root";      // user default XAMPP
$password   = "";          // password default kosong
$dbname     = "jvaquatic"; // nama database

// Buat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
