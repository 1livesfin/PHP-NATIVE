<?php
require_once __DIR__ . '/auth_check.php';
if ($user['role'] !== 'admin') {
    echo "Akses ditolak. Halaman ini hanya untuk admin.";
    exit;
}
?>