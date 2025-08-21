<?php require __DIR__ . '/../config.php'; ?>
<?php
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->execute([$username]);
  $u = $stmt->fetch();
  if($u && password_verify($password, $u['password_hash'])){
    $_SESSION['user'] = ['id'=>$u['id'],'username'=>$u['username'],'fullname'=>$u['fullname']];
    header("Location: /testproject/index.php");
    exit;
  } else {
    $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
  }
}
include __DIR__ . '/../partials/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card p-4">
      <h1 class="h4">เข้าสู่ระบบ</h1>
      <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
      <form method="post" class="d-grid gap-3">
        <input class="form-control input-dark" name="username" placeholder="ชื่อผู้ใช้" required>
        <input class="form-control input-dark" type="password" name="password" placeholder="รหัสผ่าน" required>
        <button class="btn btn-warning">เข้าสู่ระบบ</button>
        <a class="text-center small text-secondary text-decoration-none" href="/testproject/pages/register.php">สมัครสมาชิก</a>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
