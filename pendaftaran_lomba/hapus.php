<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// hanya admin yang boleh edit/hapus
if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak! Hanya admin yang bisa edit/hapus.'); window.location='daftar_peserta.php';</script>";
    exit;
}
?>

<?php
include "koneksi.php";

$id = $_GET['id'];

$sql = "DELETE FROM peserta WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "Data berhasil dihapus! <a href='daftar_peserta.php'>Kembali</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>