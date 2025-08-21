<?php include __DIR__ . '/_guard.php'; require_once __DIR__ . '/../config.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p){ header("Location: /testproject/admin/products.php"); exit; }

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$msg = $err = "";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $price = (float)($_POST['price'] ?? 0);
  $desc = trim($_POST['description'] ?? '');
  $imageName = $_FILES['image']['name'] ?? '';

  if(!$name || $price <= 0){
    $err = "กรุณากรอกชื่อสินค้าและราคาที่ถูกต้อง";
  } else {
    $finalName = $p['image'];
    if(!empty($imageName) && is_uploaded_file($_FILES['image']['tmp_name'])){
      $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
      if(!in_array($ext, ['jpg','jpeg','png','webp'])){
        $err = "ไฟล์รูปต้องเป็น jpg, jpeg, png หรือ webp";
      } else {
        $finalName = time().'_'.preg_replace('/[^a-zA-Z0-9_\.-]/','_', $imageName);
        $dest = __DIR__ . '/../assets/img/products/'.$finalName;
        if(!move_uploaded_file($_FILES['image']['tmp_name'], $dest)){
          $err = "อัปโหลดรูปใหม่ไม่สำเร็จ";
        }
      }
    }
    if(!$err){
      $upd = $pdo->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, image=? WHERE id=?");
      $upd->execute([$category_id ?: null, $name, $desc, $price, $finalName, $id]);
      $msg = "บันทึกการแก้ไขสำเร็จ";
      $stmt->execute([$id]); $p = $stmt->fetch();
    }
  }
}

include __DIR__ . '/_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">แก้ไขสินค้า #<?php echo $p['id']; ?></h1>
  <a class="btn btn-outline-light" href="/testproject/admin/products.php">← กลับ</a>
</div>
<?php if($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">ชื่อสินค้า</label>
    <input class="form-control input-dark" name="name" value="<?php echo htmlspecialchars($p['name']); ?>" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">หมวดหมู่</label>
    <select class="form-select input-dark text-light" name="category_id">
      <option value="">-- ไม่ระบุ --</option>
      <?php foreach($cats as $c): ?>
        <option value="<?php echo $c['id']; ?>" <?php if((int)$p['category_id']===(int)$c['id']) echo 'selected'; ?>>
          <?php echo htmlspecialchars($c['name']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">ราคา (บาท)</label>
    <input class="form-control input-dark" type="number" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($p['price']); ?>" required>
  </div>
  <div class="col-12">
    <label class="form-label">รายละเอียด</label>
    <textarea class="form-control input-dark" name="description" rows="3"><?php echo htmlspecialchars($p['description']); ?></textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">รูปสินค้า (อัปโหลดใหม่เพื่อเปลี่ยน)</label>
    <input class="form-control input-dark" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    <div class="mt-2">
      <img src="/testproject/assets/img/products/<?php echo htmlspecialchars($p['image']); ?>" width="120" class="rounded" onerror="this.src='/testproject/assets/img/placeholder.png'">
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-warning">บันทึก</button>
  </div>
</form>
<?php include __DIR__ . "/_footer.php"; ?>
