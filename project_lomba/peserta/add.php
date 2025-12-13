<?php
require_once("../middleware/auth_check.php");
require_once("../config/db.php");

$msg = ""; $err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? "");
    $kategori = $_POST['kategori'] ?? "";
    $sekolah = trim($_POST['sekolah'] ?? "");

    if (!$nama || !$sekolah || !in_array($kategori, ['SD','SMP','SMA/SMK'])) {
        $err = "Isi data dengan benar.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO peserta (nama, kategori, sekolah) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "sss", $nama, $kategori, $sekolah);
        mysqli_stmt_execute($stmt);
        $msg = "Pendaftar ditambahkan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Pendaftar</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Tambah Pendaftar</div>
  <nav>
    <a href="list.php">Kembali</a>
    <a class="danger" href="../auth/logout.php">Logout</a>
  </nav>
</header>
<main class="container small">
  <?php if ($msg): ?><div class="alert success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <form method="POST">
    <label>Nama</label>
    <input type="text" name="nama" required>
    <label>Kategori</label>
    <select name="kategori" required>
      <option value="SD">SD</option>
      <option value="SMP">SMP</option>
      <option value="SMA/SMK">SMA/SMK</option>
    </select>
    <label>Sekolah</label>
    <input type="text" name="sekolah" required>
    <button type="submit">Simpan</button>
  </form>
</main>
</body>
</html>