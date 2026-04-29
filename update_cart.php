<?php
require_once "cart_functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$quantities = $_POST['qty'] ?? [];
$removeId   = isset($_POST['remove']) ? (int) $_POST['remove'] : 0;

if ($removeId > 0) {
    cart_remove($removeId);
} else {
    cart_update($quantities);
}

header("Location: cart.php");
exit;
