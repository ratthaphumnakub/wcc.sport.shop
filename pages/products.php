<?php require __DIR__ . '/../config.php'; ?>
<?php include __DIR__ . '/../partials/header.php'; ?>

<?php
$where = [];
$params = [];

if (!empty($_GET['cat'])) { $where[] = "p.category_id = :cat"; $params[':cat'] = (int)$_GET['cat']; }
if (!empty($_GET['q'])) { $where[] = "p.name LIKE :q"; $params[':q'] = "%".$_GET['q']."%"; }

$sql = "SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id = p.category_id";
if ($where) { $sql .= " WHERE " . implode(" AND ", $where); }
$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
?>

<div class="row g-3 align-items-end mb-3">
  <div class="col-md-3">
    <label class="form-label">หมวดหมู่</label>
    <select class="form-select input-dark text-light" onchange="location='?cat='+this.value">
      <option value="">ทั้งหมด</option>
      <?php foreach($cats as $c): ?>
        <option value="<?php echo $c['id']; ?>" <?php if(($_GET['cat'] ?? '')==$c['id']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($c['name']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">ค้นหา</label>
    <form method="get" class="d-flex gap-2">
      <input class="form-control input-dark" type="text" name="q" placeholder="ค้นหาสินค้า..." value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
      <button class="btn btn-warning">ค้นหา</button>
    </form>
  </div>
</div>

<div class="row g-3">
  <?php foreach($products as $p): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="card h-100">
        <img class="card-img-top" src="/testproject/assets/img/products/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='/testproject/assets/img/placeholder.png'">
        <div class="card-body d-flex flex-column">
          <div class="small text-secondary"><?php echo htmlspecialchars($p['category'] ?? ''); ?></div>
          <h3 class="h6 flex-grow-1 text-light"><?php echo htmlspecialchars($p['name']); ?></h3>
          <div class="d-flex justify-content-between align-items-center">
            <div class="fw-bold text-warning">฿<?php echo money($p['price']); ?></div>
            <a href="/testproject/pages/product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-warning">ดูสินค้า</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if(!$products): ?>
    <div class="col-12"><div class="alert alert-dark border-warning">ไม่พบสินค้า</div></div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
