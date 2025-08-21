<?php include __DIR__ . '/_guard.php'; require_once __DIR__ . '/../config.php'; include __DIR__ . '/_header.php';

$products = $pdo->query("SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC")->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">จัดการสินค้า</h1>
  <a class="btn btn-warning" href="/testproject/admin/add_product.php">+ เพิ่มสินค้าใหม่</a>
</div>

<div class="table-responsive">
<table class="table table-dark align-middle">
  <thead><tr>
    <th style="width:80px">ID</th>
    <th style="width:96px">รูป</th>
    <th>ชื่อ</th>
    <th>หมวดหมู่</th>
    <th class="text-end">ราคา</th>
    <th style="width:180px">จัดการ</th>
  </tr></thead>
  <tbody>
    <?php foreach($products as $p): ?>
    <tr>
      <td><?php echo $p['id']; ?></td>
      <td><img src="/testproject/assets/img/products/<?php echo htmlspecialchars($p['image']); ?>" width="80" class="rounded" onerror="this.src='/testproject/assets/img/placeholder.png'"></td>
      <td><?php echo htmlspecialchars($p['name']); ?></td>
      <td><?php echo htmlspecialchars($p['category'] ?? ''); ?></td>
      <td class="text-end">฿<?php echo money($p['price']); ?></td>
      <td>
        <a class="btn btn-sm btn-outline-warning" href="/testproject/admin/edit_product.php?id=<?php echo $p['id']; ?>">แก้ไข</a>
        <a class="btn btn-sm btn-outline-danger" href="/testproject/admin/delete_product.php?id=<?php echo $p['id']; ?>" onclick="return confirm('ยืนยันการลบสินค้านี้?')">ลบ</a>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if(!$products): ?>
      <tr><td colspan="6" class="text-center text-secondary">ยังไม่มีสินค้า</td></tr>
    <?php endif; ?>
  </tbody>
</table>
</div>

<?php include __DIR__ . '/_footer.php'; ?>
