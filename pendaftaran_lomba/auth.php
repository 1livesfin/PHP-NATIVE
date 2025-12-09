

<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $_SESSION['login'] = true;
    $_SESSION['username'] = $row['username'];
    $_SESSION['role'] = $row['role'];

    // arahkan sesuai role
    if ($row['role'] == 'admin') {
        header("Location: daftar_peserta.php");
    } else {
        header("Location: tambah.php");
    }
} else {
    echo "<script>alert('Login gagal!'); window.location='login.php';</script>";
}
?>