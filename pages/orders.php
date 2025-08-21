<?php require __DIR__ . '/../config.php'; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>
<h1 class="h4 mb-3">ประวัติการสั่งซื้อ</h1>
<?php if(isset($_GET['placed'])): ?>
<div class="alert alert-success">สั่งซื้อเรียบร้อย! ขอบคุณที่ใช้บริการ WCC</div>
<?php endif; ?>

<?php
$user_id = $_SESSION['user']['id'] ?? null;
if($user_id){
  $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
  $stmt->execute([$user_id]);
} else {
  $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 10");
}
$orders = $stmt->fetchAll();
?>

<div class="table-responsive">
<table class="table table-dark align-middle">
  <thead><tr><th>#</th><th>ชื่อผู้รับ</th><th>ยอดสุทธิ</th><th>วันที่</th></tr></thead>
  <tbody>
    <?php foreach($orders as $o): ?>
      <tr>
        <td><?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['fullname']); ?></td>
        <td>฿<?php echo money($o['total']); ?></td>
        <td><?php echo $o['created_at']; ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if(!$orders): ?>
      <tr><td colspan="4" class="text-center text-secondary">ยังไม่มีรายการ</td></tr>
    <?php endif; ?>
  </tbody>
</table>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
