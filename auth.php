<?php
session_start();

if (!isset($_SESSION['user']) || !is_array($_SESSION['user'])) {
    header("Location: index.php?msg=" . urlencode("Please login first."));
    exit;
}

$user = $_SESSION['user'];

function is_admin(): bool {
    return isset($_SESSION['user'])
        && is_array($_SESSION['user'])
        && (($_SESSION['user']['role'] ?? '') === 'admin');
}
?>
