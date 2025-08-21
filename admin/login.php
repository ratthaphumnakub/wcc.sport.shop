<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../config.php';

$ADMIN_USER = "admin";
$ADMIN_PASS = "wcc123";

if (isset($_SESSION['admin'])) {
    header("Location: /testproject/admin/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    if ($user === $ADMIN_USER && $pass === $ADMIN_PASS) {
        $_SESSION['admin'] = $user;
        header("Location: /testproject/admin/dashboard.php");
        exit;
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}

include __DIR__ . '/_header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card p-4">
      <h1 class="h4">เข้าสู่ระบบผู้ดูแล</h1>
      <?php if(!empty($error)) echo '<div class="alert alert-danger">'.$error.'</div>'; ?>
      <form method="post" class="d-grid gap-3">
        <input class="form-control input-dark" name="username" placeholder="Username" required>
        <input class="form-control input-dark" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-warning">เข้าสู่ระบบ</button>
        <a href="/testproject/index.php" class="text-center small text-secondary text-decoration-none">← กลับหน้าเว็บไซต์</a>
      </form>
    </div>
  </div>
</div>
<?php include __DIR__ . '/_footer.php'; ?>
