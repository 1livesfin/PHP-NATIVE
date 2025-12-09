<?php
include "koneksi.php";

$id      = $_POST['id'];
$nama    = $_POST['nama'];
$sekolah = $_POST['sekolah'];
$jenjang = $_POST['jenjang'];
$kelas   = $_POST['kelas'];
$email   = $_POST['email'];
$no_hp   = $_POST['no_hp'];

$sql = "UPDATE peserta SET 
        nama='$nama', 
        sekolah='$sekolah', 
        jenjang='$jenjang', 
        kelas='$kelas', 
        email='$email', 
        no_hp='$no_hp'
        WHERE id=$id";

$success = mysqli_query($conn, $sql);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #a1c4fd, #c2e9fb);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 500px;
            margin: 100px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            text-align: center;
        }
        h2 {
            color: #333;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 16px;
        }
        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update Data Peserta</h2>
        <?php if ($success): ?>
            <div class="alert success">Data berhasil diupdate!</div>
            <a href="daftar_peserta.php">Kembali ke Daftar Peserta</a>
        <?php else: ?>
            <div class="alert error">Terjadi kesalahan saat update data.</div>
            <a href="daftar_peserta.php">Kembali</a>
        <?php endif; ?>
    </div>
</body>
</html>