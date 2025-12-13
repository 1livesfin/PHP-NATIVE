<?php
require_once("../middleware/auth_check.php");
require_once("../config/db.php");

$id = intval($_GET['id'] ?? 0);
$msg = ""; $err = "";

$stmt = mysqli_prepare($conn, "SELECT * FROM peserta WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($res);

if (!$row) { echo "Data tidak ditemukan."; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? "");
    $kategori = $_POST['kategori'] ?? "";
    $sekolah = trim($_POST['sekolah'] ?? "");

    if (!$nama || !$sekolah || !in_array($kategori, ['SD','SMP','SMA/SMK'])) {
        $err = "Isi data dengan benar.";
    } else {
        $upd = mysqli_prepare($conn, "UPDATE peserta SET nama=?, kategori=?, sekolah=? WHERE id=?");
        mysqli_stmt_bind_param($upd, "sssi", $nama, $kategori, $sekolah, $id);
        mysqli_stmt_execute($upd);
        $msg = "Perubahan disimpan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Pendaftar</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Edit Pendaftar</div>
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
    <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>
    <label>Kategori</label>
    <select name="kategori" required>
      <option value="SD" <?= $row['kategori']=='SD'?'selected':'' ?>>SD</option>
      <option value="SMP" <?= $row['kategori']=='SMP'?'selected':'' ?>>SMP</option>
      <option value="SMA/SMK" <?= $row['kategori']=='SMA/SMK'?'selected':'' ?>>SMA/SMK</option>
    </select>
    <label>Sekolah</label>
    <input type="text" name="sekolah" value="<?= htmlspecialchars($row['sekolah']) ?>" required>
    <button type="submit">Simpan</button>
  </form>
</main>
</body>
</html>