<?php
require_once("../middleware/admin_check.php");
require_once("../config/db.php");

$msg = "";
$err = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? "");
    $email    = trim($_POST['email'] ?? "");
    $role     = $_POST['role'] ?? "user";
    $password = $_POST['password'] ?? "";

    if (strlen($password) < 6) {
        $err = "Password minimal 6 karakter.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, role, password) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $role, $hash);
        if (@mysqli_stmt_execute($stmt)) {
            $msg = "User ditambahkan.";
        } else {
            $err = "Gagal tambah user. Pastikan username/email unik.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah User</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Tambah User</div>
  <nav>
    <a href="list.php">Kembali</a>
    <a class="danger" href="../auth/logout.php">Logout</a>
  </nav>
</header>
<main class="container small">
  <?php if ($msg): ?><div class="alert success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <?php if ($err): ?><div class="alert danger"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <form method="POST">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Role</label>
    <select name="role">
      <option value="user">user</option>
      <option value="admin">admin</option>
    </select>
    <label>Password</label>
    <input type="password" name="password" required>
    <button type="submit">Simpan</button>
  </form>
</main>
</body>
</html>