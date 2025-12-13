<?php
require_once("../middleware/admin_check.php");
require_once("../config/db.php");

$id = intval($_GET['id'] ?? 0);

if ($id === $user['id']) {
    echo "Tidak bisa menghapus diri sendiri.";
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: list.php");
exit;