<?php
require_once "db.php";
require_once "cart_functions.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: shop.php");
    exit;
}

// cart check
$cart = cart_get();
if (!$cart || !is_array($cart)) {
    header("Location: shop.php?msg=" . urlencode("Your cart is empty."));
    exit;
}

// customer data
$name    = trim($_POST['customer_name'] ?? '');
$phone   = trim($_POST['customer_phone'] ?? '');
$address = trim($_POST['customer_address'] ?? '');

if ($name === '' || $phone === '' || $address === '') {
    header("Location: checkout.php?msg=" . urlencode("All fields are required."));
    exit;
}

// load items from DB based on cart IDs
$ids = array_keys($cart);
$ids = array_filter($ids, function ($id) {
    return (int)$id > 0;
});

if (empty($ids)) {
    header("Location: shop.php?msg=" . urlencode("Your cart is invalid."));
    exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));

$sql = "SELECT * FROM items WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$stmt->execute($ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$items) {
    header("Location: shop.php?msg=" . urlencode("Items not found."));
    exit;
}

// calculate total & initial stock check
$total = 0.0;
foreach ($items as $item) {
    $qty = (int)($cart[$item['id']] ?? 0);
    
    if ($qty <= 0) {
        continue;
    }
    
    // স্টক পর্যাপ্ত কিনা তা চেক করা (ডাটাবেস কনস্ট্রেইন্ট ব্যর্থতা এড়াতে)
    if ($item['quantity'] < $qty) {
        header("Location: checkout.php?msg=" . urlencode("Insufficient stock for item: " . $item['name']));
        exit;
    }
    
    $total += $qty * (float) $item['price'];
}

if ($total <= 0) {
    header("Location: shop.php?msg=" . urlencode("Invalid total amount."));
    exit;
}

try {
    
    $conn->beginTransaction();

    // orders টেবিলে ব্যাকটিক্স (`\``) সহ INSERT
    $orderStmt = $conn->prepare("
        INSERT INTO `orders` (`customer_name`, `customer_phone`, `customer_address`, `total_amount`)
        VALUES (:name, :phone, :address, :total)
    ");

    $orderStmt->execute([
        ':name'    => $name,
        ':phone'   => $phone,
        ':address' => $address,
        ':total'   => $total,
    ]);

    $orderId = (int)$conn->lastInsertId();

    // order_items টেবিলে ব্যাকটিক্স (`\``) সহ INSERT
    $itemStmt = $conn->prepare("
        INSERT INTO `order_items` (`order_id`, `item_id`, `quantity`, `price`)
        VALUES (:order_id, :item_id, :qty, :price)
    ");

    $stockStmt = $conn->prepare("
        UPDATE items SET quantity = quantity - :qty WHERE id = :id
    ");

    // loop through items in cart and insert order_items + reduce stock
    foreach ($items as $item) {
        $itemId = (int)$item['id'];
        $qty    = (int)($cart[$itemId] ?? 0);

        if ($qty <= 0) {
            continue;
        }

        // insert line item
        $itemStmt->execute([
            ':order_id' => $orderId,
            ':item_id'  => $itemId,
            ':qty'      => $qty,
            ':price'    => $item['price'],
        ]);

        // reduce stock
        $stockStmt->execute([
            ':qty' => $qty,
            ':id'  => $itemId,
        ]);
    }

    // commit transaction (সফল হলে কার্ট ক্লিয়ার হবে)
    $conn->commit();

    // clear cart
    cart_clear();

    header("Location: shop.php?msg=" . urlencode("Order placed successfully!"));
    exit;

} catch (Exception $e) {
    // যদি ট্রানজ্যাকশন চালু থাকে, তবে রোলব্যাক করা
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    
    // 🛑 ডিবাগিং মোড: এই লাইনটি আসল ত্রুটি বার্তাটি দেখাবে
    die("Critical Error: " . $e->getMessage()); 
    
    // উৎপাদন পরিবেশে এটি ব্যবহার করুন:
    // header("Location: checkout.php?msg=" . urlencode("Something went wrong while placing order."));
    // exit;
}