<?php
require_once("../middleware/admin_check.php");
require_once("../config/db.php");

$total = 0;
$byRole = ['admin' => 0, 'user' => 0];

$res = mysqli_query($conn, "SELECT role, COUNT(*) as jumlah FROM users GROUP BY role");
while ($r = mysqli_fetch_assoc($res)) {
    $byRole[$r['role']] = (int)$r['jumlah'];
    $total += (int)$r['jumlah'];
}

$list = mysqli_query($conn, "SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Users</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Laporan Users</div>
  <nav>
    <a href="../index.php">Dashboard</a>
    <a class="danger" href="../auth/logout.php">Logout</a>
  </nav>
</header>
<main class="container">
  <h2>Ringkasan</h2>
  <ul class="stat">
    <li><strong>Total:</strong> <?= $total ?></li>
    <li><strong>Admin:</strong> <?= $byRole['admin'] ?></li>
    <li><strong>User:</strong> <?= $byRole['user'] ?></li>
  </ul>

  <h2>Detail Users</h2>
  <table>
    <thead>
      <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Dibuat</th></tr>
    </thead>
    <tbody>
      <?php while($u = mysqli_fetch_assoc($list)): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['role'] ?></td>
        <td><?= $u['created_at'] ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>