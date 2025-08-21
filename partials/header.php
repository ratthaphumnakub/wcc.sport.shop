<?php
// partials/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ดึงยอดเงินผู้ใช้ ถ้าล็อกอิน
$balance = 0;
if(isset($_SESSION['user'])){
    require __DIR__ . '/../config.php';
    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id=?");
    $stmt->execute([$_SESSION['user']['id']]);
    $balance = $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>WCC Sports Shop</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="/testproject/assets/css/style.css" rel="stylesheet">
<link rel="icon" href="/testproject/assets/img/ball.png">
</head>
<body class="bg-dark text-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-warning sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-warning" href="/testproject/index.php">WCC</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExample">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarsExample">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/testproject/index.php">หน้าแรก</a></li>
        <li class="nav-item"><a class="nav-link" href="/testproject/pages/products.php">เลือกสินค้า</a></li>
        <li class="nav-item"><a class="nav-link" href="/testproject/pages/cart.php">ตะกร้า</a></li>
        <li class="nav-item"><a class="nav-link" href="/testproject/pages/orders.php">ประวัติการสั่งซื้อ</a></li>
        <li class="nav-item"><a class="nav-link" href="/testproject/pages/contact.php">ติดต่อ</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3">
        <?php if(isset($_SESSION['user'])): ?>
          <span class="small">สวัสดี, <strong><?= htmlspecialchars($_SESSION['user']['fullname']); ?></strong></span>
          <!-- ยอดเงิน + เติมเงิน -->
          <span class="small text-warning">฿<?= number_format($balance,2) ?></span>
          <a class="btn btn-sm btn-warning" href="/testproject/pages/topup.php">เติมเงิน</a>
          <a class="btn btn-sm btn-outline-warning" href="/testproject/pages/logout.php">ออกจากระบบ</a>
        <?php else: ?>
          <a class="btn btn-sm btn-warning" href="/testproject/pages/login.php">เข้าสู่ระบบ</a>
        <?php endif; ?>
        <a class="btn btn-sm btn-outline-light position-relative" href="/testproject/pages/cart.php">
            ตะกร้า
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
              <?php echo array_sum(array_map(fn($i)=>$i['qty'], $_SESSION['cart'] ?? [])); ?>
            </span>
        </a>
      </div>
    </div>
  </div>
</nav>
<div class="gradient-bar"></div>
<main class="container my-4">
