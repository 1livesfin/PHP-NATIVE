<?php
require_once("../config/db.php");

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? "");
    $email    = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";
    $confirm  = $_POST['confirm'] ?? "";

    if ($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, role) VALUES (?,?,?, 'user')");
        mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hash);
        if (@mysqli_stmt_execute($stmt)) {
            $success = "Registrasi berhasil. Silakan login.";
        } else {
            $error = "Gagal registrasi. Pastikan username/email unik.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sign up</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container small">
  <h2>Sign up</h2>
  <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="POST">
    <label>Username</label>
    <input type="text" name="username" required>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <label>Konfirmasi Password</label>
    <input type="password" name="confirm" required>
    <button type="submit">Daftar</button>
  </form>
  <div class="links">
    <a href="login.php">Sudah punya akun? Login</a>
  </div>
</div>
</body>
</html>