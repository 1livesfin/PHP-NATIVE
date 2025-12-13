<?php
require_once("../middleware/auth_check.php");
require_once("../config/db.php");

$id = intval($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, "DELETE FROM peserta WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: list.php");
exit;