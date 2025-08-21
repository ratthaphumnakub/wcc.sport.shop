<?php include __DIR__ . '/_guard.php'; require_once __DIR__ . '/../config.php';

$id = (int)($_GET['id'] ?? 0);
if($id){
  $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
  $stmt->execute([$id]);
}
header("Location: /testproject/admin/products.php");
exit;
