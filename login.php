<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header("Location: index.php?msg=" . urlencode("Email and password required."));
    exit;
}

// user search
$stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
$stmt->execute([':email' => $email]);
$userRow = $stmt->fetch(PDO::FETCH_ASSOC);

if ($userRow && password_verify($password, $userRow['password'])) {

    // Log in the user
    $_SESSION['user'] = [
        'id'       => (int)$userRow['id'],
        'username' => $userRow['username'],
        'email'    => $userRow['email'],
        'role'     => $userRow['role'],
    ];

    // *** নতুন লজিক: Role-এর উপর ভিত্তি করে রিডাইরেক্ট ***
    if ($userRow['role'] === 'admin') {
        // Admin user - Redirect to Dashboard
        header("Location: dashboard.php");
    } else {
        // Regular user - Redirect to Shop
        header("Location: shop.php");
    }
    exit;
    // *** রিডাইরেক্ট লজিক শেষ ***

} else {
    
    header("Location: index.php?msg=" . urlencode("Invalid email or password."));
    exit;
}
?>