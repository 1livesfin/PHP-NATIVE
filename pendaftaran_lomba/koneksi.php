<?php
$host = "localhost";
$user = "root";   // sesuaikan dengan user MySQL
$pass = "";       // sesuaikan dengan password MySQL
$db   = "lomba_gambar";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>