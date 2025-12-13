<?php
require_once("../middleware/auth_check.php");
require_once("../config/db.php");

$kategori = trim($_GET['kategori'] ?? "");
$query = "SELECT * FROM peserta";
if (in_array($kategori, ['SD','SMP','SMA/SMK'])) {
    $query .= " WHERE kategori='" . mysqli_real_escape_string($conn, $kategori) . "'";
}
$query .= " ORDER BY created_at DESC";
$res = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Pendaftar</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Pendaftar</div>
  <nav>
    <a href="../index.php">Dashboard</a>
    <a href="add.php">Tambah Pendaftar</a>
    <a class="danger" href="../auth/logout.php">Logout</a>
  </nav>
</header>
<main class="container">
  <h2>Daftar Pendaftar</h2>
  <form method="GET" class="inline">
    <label>Filter kategori:</label>
    <select name="kategori">
      <option value="">Semua</option>
      <option value="SD" <?= $kategori=='SD'?'selected':'' ?>>SD</option>
      <option value="SMP" <?= $kategori=='SMP'?'selected':'' ?>>SMP</option>
      <option value="SMA/SMK" <?= $kategori=='SMA/SMK'?'selected':'' ?>>SMA/SMK</option>
    </select>
    <button type="submit">Terapkan</button>
  </form>

  <table>
    <thead>
      <tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Sekolah</th><th>Tanggal</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php while($p = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= $p['kategori'] ?></td>
        <td><?= htmlspecialchars($p['sekolah']) ?></td>
        <td><?= $p['created_at'] ?></td>
        <td>
          <a href="edit.php?id=<?= $p['id'] ?>">Edit</a> |
          <a class="danger" href="delete.php?id=<?= $p['id'] ?>" onclick="return confirm('Hapus pendaftar ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>