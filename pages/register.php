<?php require __DIR__ . '/../config.php'; ?>
<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
  $fullname = trim($_POST['fullname'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';

  if(!$fullname || !$phone || !$username || !$password){
    $error = "กรุณากรอกข้อมูลให้ครบ";
  } elseif($password !== $password2){
    $error = "รหัสผ่านไม่ตรงกัน";
  } else {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if($stmt->fetch()){
      $error = "ชื่อผู้ใช้นี้ถูกใช้แล้ว";
    } else {
      $hash = password_hash($password, PASSWORD_BCRYPT);
      $ins = $pdo->prepare("INSERT INTO users(fullname, phone, username, password_hash) VALUES(?,?,?,?)");
      $ins->execute([$fullname,$phone,$username,$hash]);
      header("Location: /testproject/pages/login.php");
      exit;
    }
  }
}
include __DIR__ . '/../partials/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-7 col-lg-6">
    <div class="card p-4">
      <h1 class="h4">สมัครสมาชิก</h1>
      <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
      <form method="post" class="row g-3">
        <div class="col-md-6"><input class="form-control input-dark" name="fullname" placeholder="ชื่อ นามสกุล" required></div>
        <div class="col-md-6"><input class="form-control input-dark" name="phone" placeholder="เบอร์โทรศัพท์" required></div>
        <div class="col-md-6"><input class="form-control input-dark" name="username" placeholder="Username" required></div>
        <div class="col-md-3"><input class="form-control input-dark" type="password" name="password" placeholder="Password" required></div>
        <div class="col-md-3"><input class="form-control input-dark" type="password" name="password2" placeholder="ยืนยัน Password" required></div>
        <div class="col-12 d-flex gap-2">
          <button class="btn btn-warning">สมัคร</button>
          <a href="/testproject/pages/register.php" class="btn btn-outline-light" onclick="document.querySelector('form').reset(); return false;">ยกเลิก</a>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
