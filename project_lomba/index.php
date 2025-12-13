<?php
require_once(__DIR__ . "../middleware/auth_check.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div>Halo, <?= htmlspecialchars($user['username']) ?> (<?= htmlspecialchars($user['role']) ?>)</div>
  <nav>
    <a href="/project_lomba/index.php">Dashboard</a>
    <a href="/project_lomba/peserta/list.php">Pendaftar</a>
    <?php if ($user['role'] === 'admin'): ?>
      <a href="/project_lomba/users/list.php">Users</a>
      <a href="/project_lomba/laporan/user.php">Laporan Users</a>
    <?php endif; ?>
    <a href="/project_lomba/laporan/peserta.php">Laporan Pendaftaran</a>
    <a class="danger" href="/project_lomba/auth/logout.php">Logout</a>
  </nav>
</header>

<main class="container">
  <h2>Dashboard</h2>
  <p>Sistem pendaftaran lomba menggambar untuk kategori SD, SMP, SMA/SMK.</p>
  <div class="grid">
    <a class="card" href="/project_lomba/peserta/list.php"><strong>Pendaftar</strong><span>Kelola data peserta</span></a>
    <?php if ($user['role'] === 'admin'): ?>
      <a class="card" href="/project_lomba/users/list.php"><strong>Users</strong><span>Kelola akun pengguna</span></a>
      <a class="card" href="/project_lomba/laporan/user.php"><strong>Laporan Users</strong><span>Rekap akun</span></a>
    <?php endif; ?>
    <a class="card" href="/project_lomba/laporan/peserta.php"><strong>Laporan Pendaftaran</strong><span>Rekap peserta</span></a>
  </div>
</main>
</body>
</html>