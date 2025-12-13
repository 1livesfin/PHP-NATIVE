<?php
require_once("../middleware/admin_check.php");
require_once("../config/db.php");

$res = mysqli_query($conn, "SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Users</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Users</div>
  <nav>
    <a href="../index.php">Dashboard</a>
    <a href="add.php">Tambah User</a>
    <a class="danger" href="../auth/logout.php">Logout</a>
  </nav>
</header>

<main class="container">
  <h2>Daftar Users</h2>
  <table>
    <thead>
      <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr>
    </thead>
    <tbody>
      <?php while($u = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= $u['role'] ?></td>
        <td><?= $u['created_at'] ?></td>
        <td>
          <a href="edit.php?id=<?= $u['id'] ?>">Edit</a> |
          <a class="danger" href="delete.php?id=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')">Hapus</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</main>
</body>
</html>