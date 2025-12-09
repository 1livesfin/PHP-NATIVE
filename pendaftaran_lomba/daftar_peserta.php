<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// hanya admin yang boleh akses daftar peserta
if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak! Hanya admin yang bisa melihat daftar peserta.'); window.location='tambah.php';</script>";
    exit;
}
?>

<?php
include "koneksi.php";
$result = mysqli_query($conn, "SELECT * FROM peserta ORDER BY tanggal_daftar DESC");
?>

<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #4CAF50;
            color: white;
        }
        tr:hover {
            background: #f1f1f1;
        }
        a {
            text-decoration: none;
            color: #2196F3;
            font-weight: bold;
        }
        a:hover {
            color: #0b7dda;
        }
    </style>
</head>
<body>
    <h2>Daftar Peserta Lomba Menggambar</h2>
    <a href="tambah.php" style="display:inline-block; margin:10px; padding:10px; background:#4CAF50; color:white; text-decoration:none; border-radius:5px;">+ Tambah Peserta</a>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Sekolah</th>
            <th>Jenjang</th>
            <th>Kelas</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Tanggal Daftar</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>".$no++."</td>
                    <td>".$row['nama']."</td>
                    <td>".$row['sekolah']."</td>
                    <td>".$row['jenjang']."</td>
                    <td>".$row['kelas']."</td>
                    <td>".$row['email']."</td>
                    <td>".$row['no_hp']."</td>
                    <td>".$row['tanggal_daftar']."</td>
                    <td>
                        <a href='edit.php?id=".$row['id']."'>Edit</a> | 
                        <a href='hapus.php?id=".$row['id']."' onclick=\"return confirm('Yakin hapus?');\">Hapus</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>
    <a href="logout.php" style="float:right; margin:10px; padding:8px; background:#f44336; color:white; text-decoration:none; border-radius:5px;">Logout</a>
</body>
</html>