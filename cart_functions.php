<?php
// cart_functions.php
// Simple session-based cart used by shop, cart, checkout, etc.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cart structure:
 * $_SESSION['cart'] = [
 *    item_id => quantity,
 * ];
 */

function cart_get(): array {
    return $_SESSION['cart'] ?? [];
}

function cart_add(int $itemId, int $qty = 1): void {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (!isset($_SESSION['cart'][$itemId])) {
        $_SESSION['cart'][$itemId] = 0;
    }

    $qty = max(1, $qty);
    $_SESSION['cart'][$itemId] += $qty;
}

function cart_update(array $quantities): void {
    if (!isset($_SESSION['cart'])) {
        return;
    }

    foreach ($quantities as $id => $qty) {
        $id  = (int) $id;
        $qty = (int) $qty;

        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }

    if (empty($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
}

function cart_remove(int $itemId): void {
    if (isset($_SESSION['cart'][$itemId])) {
        unset($_SESSION['cart'][$itemId]);
    }
}

function cart_clear(): void {
    unset($_SESSION['cart']);
}

function cart_count(): int {
    $cart = cart_get();
    $count = 0;
    foreach ($cart as $qty) {
        $count += (int) $qty;
    }
    return $count;
}
