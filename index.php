<?php
require __DIR__ . '/config.php';
include __DIR__ . '/partials/header.php';
?>

<section class="hero mb-4 position-relative">
  <div class="overlay p-5 p-md-6">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1 class="display-5 fw-bold text-white">WCC Sports Shop</h1>
        <p class="lead text-secondary">รองเท้าบาส, รองเท้าฟุตบอล และอุปกรณ์กีฬาคุณภาพ</p>
        <a href="/testproject/pages/products.php" class="btn btn-warning btn-lg mt-2">เลือกสินค้า</a>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-end">
        <span class="badge badge-category">ใหม่</span>
        <span class="badge badge-category">ลดราคา</span>
      </div>
    </div>
  </div>
</section>

<section class="mb-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">หมวดหมู่ยอดนิยม</h2>
    <a class="text-warning text-decoration-none" href="/testproject/pages/products.php">ดูทั้งหมด</a>
  </div>
  <div class="row g-3">
    <?php
      $cats = $pdo->query("SELECT id, name FROM categories ORDER BY name LIMIT 6")->fetchAll();
      if($cats):
        foreach($cats as $c):
    ?>
      <div class="col-6 col-md-4 col-lg-2">
        <a class="text-decoration-none" href="/testproject/pages/products.php?cat=<?= $c['id'] ?>">
          <div class="card text-center p-3 h-100">
            <div class="fs-3">🏷️</div>
            <div class="fw-semibold mt-2 text-light"><?= htmlspecialchars($c['name']) ?></div>
          </div>
        </a>
      </div>
    <?php
        endforeach;
      else:
    ?>
      <p class="text-secondary">ยังไม่มีหมวดหมู่</p>
    <?php endif; ?>
  </div>
</section>

<section class="mb-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">สินค้าแนะนำ</h2>
    <a class="text-warning text-decoration-none" href="/testproject/pages/products.php?featured=1">ดูทั้งหมด</a>
  </div>
  <div class="row g-3">
    <?php
      $stmt = $pdo->query("SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id = p.category_id ORDER BY p.created_at DESC LIMIT 8");
      $products = $stmt->fetchAll();
      if($products):
        foreach($products as $p):
    ?>
      <div class="col-6 col-md-4 col-lg-3">
        <div class="card h-100">
          <img class="card-img-top" src="/testproject/assets/img/products/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='/testproject/assets/img/placeholder.png'">
          <div class="card-body d-flex flex-column">
            <div class="small text-secondary"><?= htmlspecialchars($p['category'] ?? '') ?></div>
            <h3 class="h6 flex-grow-1 text-light"><?= htmlspecialchars($p['name']) ?></h3>
            <div class="d-flex justify-content-between align-items-center">
              <div class="fw-bold text-warning">฿<?= money($p['price']) ?></div>
              <a href="/testproject/pages/product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">ดูสินค้า</a>
            </div>
          </div>
        </div>
      </div>
    <?php
        endforeach;
      else:
    ?>
      <p class="text-secondary">ยังไม่มีสินค้าแนะนำ</p>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
