<?php require __DIR__ . '/../config.php'; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>
<?php
$items = $_SESSION['cart'] ?? [];
if(!$items){ echo '<div class="alert alert-dark border-warning">ตะกร้าว่าง</div>'; include __DIR__ . '/../partials/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  $fullname = trim($_POST['fullname'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $address = trim($_POST['address'] ?? '');

  if($fullname && $phone && $address){
    $pdo->beginTransaction();
    $user_id = $_SESSION['user']['id'] ?? null;
    $stmt = $pdo->prepare("INSERT INTO orders(user_id, fullname, phone, address, total) VALUES(?,?,?,?,?)");
    $subtotal = 0; foreach($items as $it){ $subtotal += $it['price']*$it['qty']; }
    $shipping = $subtotal > 0 ? 50 : 0;
    $total = $subtotal + $shipping;
    $stmt->execute([$user_id, $fullname, $phone, $address, $total]);
    $order_id = $pdo->lastInsertId();

    $oi = $pdo->prepare("INSERT INTO order_items(order_id, product_id, name, price, qty) VALUES(?,?,?,?,?)");
    foreach($items as $it){ $oi->execute([$order_id, $it['id'], $it['name'], $it['price'], $it['qty']]); }

    $pdo->commit();
    $_SESSION['cart'] = [];
    header("Location: /testproject/pages/orders.php?placed=1&id=".$order_id);
    exit;
  } else {
    echo '<div class="alert alert-danger">กรุณากรอกข้อมูลให้ครบ</div>';
  }
}
?>
<h1 class="h4 mb-3">ชำระเงิน</h1>
<form method="post" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">ชื่อ-นามสกุล</label>
    <input class="form-control input-dark" name="fullname" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">เบอร์โทร</label>
    <input class="form-control input-dark" name="phone" required>
  </div>
  <div class="col-12">
    <label class="form-label">ที่อยู่จัดส่ง</label>
    <textarea class="form-control input-dark" name="address" rows="3" required></textarea>
  </div>
  <div class="col-12">
    <button class="btn btn-warning">ยืนยันการสั่งซื้อ</button>
  </div>
</form>
<?php include __DIR__ . '/../partials/footer.php'; ?>
