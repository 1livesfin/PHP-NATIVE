<?php
require_once("../middleware/auth_check.php");
require_once("../config/db.php");

$counts = ['SD'=>0,'SMP'=>0,'SMA/SMK'=>0];
$resC = mysqli_query($conn, "SELECT kategori, COUNT(*) as jumlah FROM peserta GROUP BY kategori");
while ($r = mysqli_fetch_assoc($resC)) {
    $counts[$r['kategori']] = (int)$r['jumlah'];
}
$total = array_sum($counts);

$list = mysqli_query($conn, "SELECT * FROM peserta ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Pendaftaran</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Laporan Pendaftaran</div>
  <nav>
    <a href="../index.php">Dashboard</a>
    <a class="danger" href="../auth/logout.php">Logout</a>
  </nav>
</header>
<main class="container">
  <h2>Ringkasan</h2>
  <ul class="stat">
    <li><strong>Total:</strong> <?= $total ?></li>
    <li><strong>SD:</strong> <?= $counts['SD'] ?></li>
    <li><strong>SMP:</strong> <?= $counts['SMP'] ?></li>
    <li><strong>SMA/SMK:</strong> <?= $counts['SMA/SMK'] ?></li>
  </ul>

  <h2>Detail Pendaftar</h2>
  <table>
    <thead>
      <tr><th>ID</th><th>Nama</th><th>Kategori</th><th>Sekolah</th><th>Tanggal</th></tr>
    </thead>
    <tbody>
      <?php while($p = mysqli_fetch_assoc($list)): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= $p['kategori'] ?></td>
        <td><?= htmlspecialchars($p['sekolah']) ?></td>
        <td><?= $p['created_at'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>