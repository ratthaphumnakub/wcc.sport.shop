<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>WCC Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="/testproject/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-warning sticky-top">
  <div class="container">
    <a class="navbar-brand text-warning fw-bold" href="/testproject/admin/dashboard.php">WCC Admin</a>
    <div class="ms-auto">
      <?php if(isset($_SESSION['admin'])): ?>
        <span class="me-2 small text-secondary">เข้าสู่ระบบเป็น: <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong></span>
        <a class="btn btn-sm btn-outline-warning" href="/testproject/admin/logout.php">ออกจากระบบ</a>
      <?php endif; ?>
    </div>
  </div>
</nav>
<div class="gradient-bar"></div>
<main class="container my-4">
