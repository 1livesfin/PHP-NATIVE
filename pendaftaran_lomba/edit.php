<?php
include "koneksi.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM peserta WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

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

<!DOCTYPE html>
<html>
<head>
    <title>Edit Peserta</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #ffecd2, #fcb69f);
            margin: 0;
            padding: 0;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn {
            margin-top: 15px;
            width: 48%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn-update {
            background: #4CAF50;
            color: white;
        }
        .btn-update:hover {
            background: #45a049;
        }
        .btn-cancel {
            background: #f44336;
            color: white;
        }
        .btn-cancel:hover {
            background: #d32f2f;
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Peserta</h2>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            
            <label>Nama:</label>
            <input type="text" name="nama" value="<?php echo $row['nama']; ?>" required>
            
            <label>Sekolah:</label>
            <input type="text" name="sekolah" value="<?php echo $row['sekolah']; ?>" required>
            
            <label>Jenjang:</label>
            <select name="jenjang" required>
                <option value="SD" <?php if($row['jenjang']=='SD') echo 'selected'; ?>>SD</option>
                <option value="SMP" <?php if($row['jenjang']=='SMP') echo 'selected'; ?>>SMP</option>
                <option value="SMA" <?php if($row['jenjang']=='SMA') echo 'selected'; ?>>SMA</option>
                <option value="SMK" <?php if($row['jenjang']=='SMK') echo 'selected'; ?>>SMK</option>
            </select>
            
            <label>Kelas:</label>
            <input type="text" name="kelas" value="<?php echo $row['kelas']; ?>" required>
            
            <label>Email:</label>
            <input type="email" name="email" value="<?php echo $row['email']; ?>">
            
            <label>No HP:</label>
            <input type="text" name="no_hp" value="<?php echo $row['no_hp']; ?>">
            
            <div class="btn-group">
                <button type="submit" class="btn btn-update">Update</button>
                <a href="daftar_peserta.php" class="btn btn-cancel" style="text-align:center; line-height:35px;">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>

