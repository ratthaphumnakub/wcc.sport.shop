<?php
require __DIR__ . '/../config.php';
include __DIR__ . '/../partials/header.php';

if(!isset($_SESSION['user'])) {
    header("Location: /testproject/pages/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

// ดึงยอดเงินปัจจุบัน
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id=?");
$stmt->execute([$user_id]);
$balance = $stmt->fetchColumn();

$msg = '';

if(isset($_POST['submit'])){
    $amount = (float)$_POST['amount'];
    $file = $_FILES['slip'] ?? null;

    if($amount > 0 && $file && $file['error'] == 0){
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'slip_'.$user_id.'_'.time().'.'.$ext;
        move_uploaded_file($file['tmp_name'], __DIR__.'/../assets/img/slips/'.$filename);

        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, amount, slip_image) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $amount, $filename]);

        $msg = "ส่งสลีปเรียบร้อย รอแอดมินตรวจสอบ";
    } else {
        $msg = "กรอกจำนวนเงินหรืออัปโหลดรูปสลีปไม่ถูกต้อง";
    }
}
?>

<h1 class="h4 mb-3">เติมเงินเข้าบัญชี</h1>

<div class="mb-3">
    <strong>ยอดเงินปัจจุบัน:</strong> ฿<?= number_format($balance,2) ?>
</div>

<?php if($msg) echo "<div class='alert alert-info'>$msg</div>"; ?>

<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label>จำนวนเงิน</label>
    <input type="number" name="amount" class="form-control" min="1" required>
  </div>
  <div class="mb-3">
    <label>สลีปโอนเงิน (ไฟล์ jpg/png)</label>
    <input type="file" name="slip" class="form-control" accept=".jpg,.jpeg,.png" required>
  </div>
  <div class="mb-3">
    <label>QR ธนาคาร</label><br>
    <img src="/testproject/assets/img/qr_bank.png" width="200">
  </div>
  <button name="submit" class="btn btn-warning">ส่งสลีป</button>
</form>

<?php include __DIR__ . '/../partials/footer.php'; ?>
