<?php
require_once "auth.php";
require_once "db.php";

if (!is_admin()) {
    die("Only admin can perform this action.");
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM items WHERE id = :id");
$stmt->execute([':id' => $id]);

header("Location: dashboard.php");
exit;
?>
