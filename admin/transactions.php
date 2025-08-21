<?php 
include __DIR__ . '/_guard.php'; 
include __DIR__ . '/_header.php'; 

// ตรวจสอบ admin login
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// อนุมัติ / ปฏิเสธ
if(isset($_GET['approve'])){
    $id = $_GET['approve'];
    $stmt = $pdo->prepare("SELECT * FROM transactions WHERE id=?");
    $stmt->execute([$id]);
    $tr = $stmt->fetch();
    if($tr){
        // อัปเดตยอดเงินผู้ใช้
        $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id=?")->execute([$tr['amount'], $tr['user_id']]);
        // อัปเดตสถานะ Transaction
        $pdo->prepare("UPDATE transactions SET status='approved' WHERE id=?")->execute([$id]);
    }
    header("Location: transactions.php");
    exit;
}

if(isset($_GET['reject'])){
    $id = $_GET['reject'];
    $pdo->prepare("UPDATE transactions SET status='rejected' WHERE id=?")->execute([$id]);
    header("Location: transactions.php");
    exit;
}

// ลบ Transaction
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM transactions WHERE id=?")->execute([$id]);
    header("Location: transactions.php");
    exit;
}

// ดึงรายการทั้งหมด
$rows = $pdo->query("SELECT t.*, u.username FROM transactions t JOIN users u ON t.user_id=u.id ORDER BY t.created_at DESC")->fetchAll();
?>

<h1 class="h4 mb-3">ตรวจสอบสลีปเติมเงิน</h1>
<table class="table table-dark table-striped align-middle">
<tr>
    <th>ID</th>
    <th>ผู้ใช้</th>
    <th>จำนวนเงิน</th>
    <th>สลีป</th>
    <th>สถานะ</th>
    <th>จัดการ</th>
</tr>
<?php foreach($rows as $r): ?>
<tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['username']) ?></td>
    <td>฿<?= number_format($r['amount'],2) ?></td>
    <td><img src="/testproject/assets/img/slips/<?= $r['slip_image'] ?>" width="100"></td>
    <td><?= ucfirst($r['status']) ?></td>
    <td>
        <?php if($r['status']=='pending'): ?>
            <a href="?approve=<?= $r['id'] ?>" class="btn btn-success btn-sm">อนุมัติ</a>
            <a href="?reject=<?= $r['id'] ?>" class="btn btn-danger btn-sm">ปฏิเสธ</a>
        <?php else: ?>
            <a href="?delete=<?= $r['id'] ?>" class="btn btn-warning btn-sm" onclick="return confirm('คุณต้องการลบรายการนี้จริงหรือไม่?')">ลบ</a>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php include __DIR__ . '/../partials/footer.php'; ?>
