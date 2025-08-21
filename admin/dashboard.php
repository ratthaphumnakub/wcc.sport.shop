<?php 
include __DIR__ . '/_guard.php'; 
include __DIR__ . '/_header.php'; 
?>

<div class="row g-3">
  <div class="col-12 d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4">แดชบอร์ด</h1>
    <a class="btn btn-warning" href="/testproject/admin/products.php">ไปหน้าจัดการสินค้า</a>
  </div>

  <div class="col-md-4">
    <div class="card p-3">
      <div class="h6 text-secondary">เมนูลัด</div>
      <div class="d-grid gap-2 mt-2">
        <a class="btn btn-outline-warning" href="/testproject/admin/add_product.php">+ เพิ่มสินค้าใหม่</a>
        <a class="btn btn-outline-light" href="/testproject/pages/orders.php">ดูคำสั่งซื้อ (ฝั่งผู้ใช้)</a>
        <a class="btn btn-outline-success" href="/testproject/admin/transactions.php">ตรวจสอบเติมเงิน (Transactions)</a>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card p-3">
      <div class="h6 text-secondary">วิธีใช้งานเร็ว</div>
      <ol class="mb-0">
        <li>ไปที่ <code>จัดการสินค้า</code> เพื่อแก้ไข/ลบ</li>
        <li>ไปที่ <code>เพิ่มสินค้าใหม่</code> เพื่ออัปโหลดรูปและบันทึก</li>
        <li>ไปที่ <code>ตรวจสอบเติมเงิน</code> เพื่ออนุมัติหรือปฏิเสธสลีป</li>
      </ol>
    </div>
  </div>
</div>

<?php include __DIR__ . '/_footer.php'; ?>
