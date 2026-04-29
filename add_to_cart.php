<?php
require_once "db.php";
require_once "cart_functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: shop.php");
    exit;
}

$itemId = (int) ($_POST['item_id'] ?? 0);
$qty    = (int) ($_POST['qty'] ?? 1);

if ($itemId <= 0 || $qty <= 0) {
    header("Location: shop.php");
    exit;
}

// Check item exists
$stmt = $conn->prepare("SELECT id FROM items WHERE id = :id");
$stmt->execute([':id' => $itemId]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    header("Location: shop.php");
    exit;
}

cart_add($itemId, $qty);

header("Location: cart.php");
exit;
