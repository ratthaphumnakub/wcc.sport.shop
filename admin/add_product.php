<?php include __DIR__ . '/_guard.php'; require_once __DIR__ . '/../config.php';

$cats = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
$msg = $err = "";

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $price = (float)($_POST['price'] ?? 0);
  $desc = trim($_POST['description'] ?? '');

  if(!$name || $price <= 0){
    $err = "กรุณากรอกชื่อสินค้าและราคาที่ถูกต้อง";
  } else {
    $imageName = $_FILES['image']['name'] ?? '';
    $finalName = 'placeholder.png';
    if(!empty($imageName) && is_uploaded_file($_FILES['image']['tmp_name'])){
      $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
      if(!in_array($ext, ['jpg','jpeg','png','webp'])){
        $err = "ไฟล์รูปต้องเป็น jpg, jpeg, png หรือ webp";
      } else {
        $finalName = time().'_'.preg_replace('/[^a-zA-Z0-9_\.-]/','_', $imageName);
        $dest = __DIR__ . '/../assets/img/products/'.$finalName;
        if(!move_uploaded_file($_FILES['image']['tmp_name'], $dest)){
          $err = "อัปโหลดรูปไม่สำเร็จ";
        }
      }
    }
    if(!$err){
      $stmt = $pdo->prepare("INSERT INTO products(category_id, name, description, price, image) VALUES(?,?,?,?,?)");
      $stmt->execute([$category_id ?: null, $name, $desc, $price, $finalName]);
      $msg = "เพิ่มสินค้าสำเร็จ";
    }
  }
}

include __DIR__ . '/_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h4">เพิ่มสินค้าใหม่</h1>
  <a class="btn btn-outline-light" href="/testproject/admin/products.php">← กลับ</a>
</div>
<?php if($msg): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
<?php if($err): ?><div class="alert alert-danger"><?php echo $err; ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="row g-3">
  <div class="col-md-6">
    <label class="form-label">ชื่อสินค้า</label>
    <input class="form-control input-dark" name="name" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">หมวดหมู่</label>
    <select class="form-select input-dark text-light" name="category_id">
      <option value="">-- ไม่ระบุ --</option>
      <?php foreach($cats as $c): ?>
        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">ราคา (บาท)</label>
    <input class="form-control input-dark" type="number" name="price" step="0.01" min="0" required>
  </div>
  <div class="col-12">
    <label class="form-label">รายละเอียด</label>
    <textarea class="form-control input-dark" name="description" rows="3"></textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">รูปสินค้า</label>
    <input class="form-control input-dark" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
    <div class="form-text text-secondary">ถ้าไม่อัปโหลด จะใช้ placeholder อัตโนมัติ</div>
  </div>
  <div class="col-12">
    <button class="btn btn-warning">บันทึก</button>
  </div>
</form>
<?php include __DIR__ . "/_footer.php"; ?>
