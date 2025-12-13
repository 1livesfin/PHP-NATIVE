<?php
require_once("../config/db.php");

$info = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? "");

    // Buat token reset sederhana (untuk demo)
    $token = bin2hex(random_bytes(16));

    $stmt = mysqli_prepare($conn, "UPDATE users SET reset_token = ? WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "ss", $token, $email);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        // Di sistem nyata, kirim email berisi link reset
        $info = "Token reset dibuat. Gunakan token: $token untuk setel ulang password di bawah.";
    } else {
        $error = "Email tidak ditemukan.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['token'], $_POST['new_password'])) {
    $token = trim($_POST['token']);
    $new   = $_POST['new_password'];

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE reset_token = ?");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);

    if ($user) {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $upd = mysqli_prepare($conn, "UPDATE users SET password = ?, reset_token = NULL WHERE id = ?");
        mysqli_stmt_bind_param($upd, "si", $hash, $user['id']);
        mysqli_stmt_execute($upd);
        $info = "Password berhasil direset. Silakan login.";
    } else {
        $error = "Token tidak valid.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lupa password</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container small">
  <h2>Lupa password</h2>
  <?php if ($info): ?><div class="alert info"><?= htmlspecialchars($info) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST">
    <h3>Buat token reset</h3>
    <label>Email</label>
    <input type="email" name="email" required>
    <button type="submit">Buat Token</button>
  </form>

  <form method="POST" style="margin-top: 16px;">
    <h3>Reset password dengan token</h3>
    <label>Token</label>
    <input type="text" name="token" required>
    <label>Password baru</label>
    <input type="password" name="new_password" required>
    <button type="submit">Reset Password</button>
  </form>

  <div class="links"><a href="login.php">Kembali ke login</a></div>
</div>
</body>
</html>