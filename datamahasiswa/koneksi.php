<?php
$servername = "localhost";
$username   = "root";   // default XAMPP
$password   = "";       // kosong default XAMPP
$database   = "mahasiswa_db";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
