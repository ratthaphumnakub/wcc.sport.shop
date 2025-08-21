<?php 
require __DIR__ . '/../config.php'; 
include __DIR__ . '/../partials/header.php'; 

// ลบสินค้า
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    if(isset($_SESSION['cart'][$id])){
        unset($_SESSION['cart'][$id]);
    }
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

// อัปเดตจำนวนสินค้า
if(isset($_POST['update'])){
  foreach($_POST['qty'] ?? [] as $id=>$q){
    $q = (int)$q;
    if($q <= 0) unset($_SESSION['cart'][$id]);
    else $_SESSION['cart'][$id]['qty'] = $q;
  }
}

$items = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach($items as $it){ $subtotal += $it['price'] * $it['qty']; }
$shipping = $subtotal > 0 ? 50 : 0;
$total = $subtotal + $shipping;
?>

<h1 class="h4 mb-3">ตะกร้าสินค้า</h1>
<form method="post">
<table class="table table-dark align-middle">
  <thead><tr><th>สินค้า</th><th class="text-center" style="width:150px">จำนวน</th><th class="text-end">ราคา</th></tr></thead>
  <tbody>
    <?php foreach($items as $it): ?>
    <tr>
      <td>
        <div class="d-flex align-items-center gap-3">
          <img src="/testproject/assets/img/products/<?php echo htmlspecialchars($it['image']); ?>" class="rounded" width="64" onerror="this.src='/testproject/assets/img/placeholder.png'">
          <div>
            <div class="fw-semibold"><?php echo htmlspecialchars($it['name']); ?></div>
            <a href="?remove=<?php echo $it['id']; ?>" class="small text-danger text-decoration-none">ลบ</a>
          </div>
        </div>
      </td>
      <td class="text-center" style="width:150px">
        <input class="form-control input-dark text-center" type="number" name="qty[<?php echo $it['id']; ?>]" value="<?php echo $it['qty']; ?>" min="0">
      </td>
      <td class="text-end">฿<?php echo money($it['price']*$it['qty']); ?></td>
    </tr>
    <?php endforeach; ?>
    <?php if(!$items): ?>
    <tr><td colspan="3" class="text-center text-secondary">ยังไม่มีสินค้าในตะกร้า</td></tr>
    <?php endif; ?>
  </tbody>
</table>
<div class="d-flex justify-content-between">
  <button name="update" class="btn btn-outline-warning">อัปเดตตะกร้า</button>
  <div class="text-end">
    <div>ราคารวม: ฿<?php echo money($subtotal); ?></div>
    <div>ค่าจัดส่ง: ฿<?php echo money($shipping); ?></div>
    <div class="h5 mt-2">ยอดสุทธิ: ฿<?php echo money($total); ?></div>
    <a class="btn btn-warning mt-2 <?php echo !$items?'disabled':''; ?>" href="/testproject/pages/checkout.php">ชำระเงิน</a>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
