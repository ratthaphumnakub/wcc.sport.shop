<?php require __DIR__ . '/../config.php'; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>
<?php
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p){ echo '<div class="alert alert-dark border-warning">ไม่พบสินค้า</div>'; include __DIR__ . '/../partials/footer.php'; exit; }

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_to_cart'])){
  $qty = max(1,(int)$_POST['qty']);
  if(!isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id] = ['id'=>$id,'name'=>$p['name'],'price'=>$p['price'],'image'=>$p['image'],'qty'=>$qty];
  } else {
    $_SESSION['cart'][$id]['qty'] += $qty;
  }
  echo '<div class="alert alert-success">เพิ่มสินค้าลงตะกร้าแล้ว</div>';
}
?>
<div class="row g-4">
  <div class="col-md-6">
    <img class="img-fluid rounded" src="/testproject/assets/img/products/<?php echo htmlspecialchars($p['image']); ?>" alt="" onerror="this.src='/testproject/assets/img/placeholder.png'">
  </div>
  <div class="col-md-6">
    <div class="d-flex justify-content-between align-items-start">
      <div>
        <span class="badge badge-category"><?php echo htmlspecialchars($p['category']); ?></span>
        <h1 class="h3 mt-2"><?php echo htmlspecialchars($p['name']); ?></h1>
      </div>
      <div class="h4 text-warning">฿<?php echo money($p['price']); ?></div>
    </div>
    <p class="text-secondary"><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
    <form method="post" class="d-flex gap-2">
      <input type="hidden" name="add_to_cart" value="1">
      <input class="form-control w-auto input-dark" type="number" name="qty" value="1" min="1">
      <button class="btn btn-warning">เพิ่มลงตะกร้า</button>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
