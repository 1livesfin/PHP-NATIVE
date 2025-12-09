<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

$sql = "SELECT jenjang, COUNT(*) as jumlah FROM peserta GROUP BY jenjang";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peserta</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; }
        table { width: 50%; margin: 50px auto; border-collapse: collapse; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: center; }
        th { background: #4CAF50; color: white; }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Laporan Peserta Berdasarkan Jenjang</h2>
    <table>
        <tr>
            <th>Jenjang</th>
            <th>Jumlah Peserta</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['jenjang']; ?></td>
            <td><?php echo $row['jumlah']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    echo "<script>alert('Akses ditolak! Hanya admin yang bisa melihat laporan.'); window.location='tambah.php';</script>";
    exit;
}
?>