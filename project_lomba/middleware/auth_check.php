<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: project_lomba/auth/login.php");
    exit;
}
$user = $_SESSION['user'];
?>