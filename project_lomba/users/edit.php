<?php
require_once("../middleware/admin_check.php");
require_once("../config/db.php");

$id = intval($_GET['id'] ?? 0);
$msg = ""; $err = "";

$stmt = mysqli_prepare($conn, "SELECT id, username, email, role FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$userRow = mysqli_fetch_assoc($res);

if (!$userRow) { echo "User tidak ditemukan."; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? "");
    $email    = trim($_POST['email'] ?? "");
    $role     = $_POST['role'] ?? "user";
    $password = $_POST['password'] ?? "";

    if ($password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $upd = mysqli_prepare($conn, "UPDATE users SET username=?, email=?, role=?, password=? WHERE id=?");
        mysqli_stmt_bind_param($upd, "ssssi", $username, $email, $role, $hash, $id);
    } else {
        $upd = mysqli_prepare($conn, "UPDATE users SET username=?, email=?, role=? WHERE id=?");
        mysqli_stmt_bind_param($upd, "sssi", $username, $email, $role, $id);
    }
    if (@mysqli_stmt_execute($upd)) {
        $msg = "Perubahan disimpan.";
    } else {
        $err = "Gagal update. Cek keunikan username/email.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<header class="topbar">
  <div>Edit User</div>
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
    <input type="text" name="username" value="<?= htmlspecialchars($userRow['username']) ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($userRow['email']) ?>" required>
    <label>Role</label>
    <select name="role">
      <option value="user" <?= $userRow['role']=='user'?'selected':'' ?>>user</option>
      <option value="admin" <?= $userRow['role']=='admin'?'selected':'' ?>>admin</option>
    </select>
    <label>Password (kosongkan jika tidak diubah)</label>
    <input type="password" name="password">
    <button type="submit">Simpan</button>
  </form>
</main>
</body>
</html>