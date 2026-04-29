<?php
// ১. সেশন স্টার্ট যোগ করা হয়েছে
session_start(); 
require_once "db.php";
require_once "cart_functions.php";

$cart = cart_get();
$items = [];
$subtotal = 0.0;

if ($cart) {
    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql = "SELECT * FROM items WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->execute($ids);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as &$item) {
        $qty = $cart[$item['id']] ?? 0;
        $lineTotal = $qty * (float) $item['price'];
        $item['cart_qty'] = $qty;
        $item['line_total'] = $lineTotal;
        $subtotal += $lineTotal;
    }
    unset($item);
}

// লগইন স্ট্যাটাস চেক করা (নেভিগেশনের জন্য)
$is_logged_in = isset($_SESSION['user']);
$is_admin = $is_logged_in && (($_SESSION['user']['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Cart – Joarder Mart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/jm/css/styles.css" />
  
  <style>
    /* ------------------------------------------- */
    /* *** COMMON MODERN STYLES (Shop/Cart) *** */
    /* ------------------------------------------- */
    
    /* Navbar Pill Shape (Shop.php-এর সাথে সামঞ্জস্যপূর্ণ) */
    .header { background: transparent !important; padding: 20px 0 0; border-bottom: none !important; }
    .nav.container {
        max-width: fit-content !important; margin: 0 auto; background: #ffffff !important;
        border-radius: 999px; padding: 0 10px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb; display: flex; align-items: center; height: 55px;
    }
    .nav__logo { color: #111827 !important; font-size: 1.4rem !important; }
    .nav__logo span { color: #4CAF50; }
    .nav__list { list-style: none; display: flex; gap: 8px; align-items: center; padding: 0; margin: 0; }
    .nav__link { color: #374151 !important; font-size: 0.9rem; padding: 6px 14px; border-radius: 999px; }
    .nav__link:hover { background: #f3f4f6; color: #111827 !important; }
    .logout-pill-btn { background: #dc2626 !important; color: #ffffff !important; padding: 8px 18px !important; border-radius: 999px; font-weight: 600; margin-left: 15px; }

    /* আধুনিক কার্ড স্টাইল (Table Container) */
    .cart-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.06);
        overflow: hidden;
        border: 1px solid #e0e0e0;
    }

    /* টেবিল স্টাইল */
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 1rem;
    }

    .modern-table th {
        background: #f9fafb;
        padding: 1rem 1.25rem;
        text-align: left;
        color: #111827;
        font-weight: 600;
        border-bottom: 2px solid #e5e7eb;
    }

    .modern-table td {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }
    
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    /* Qty ইনপুট */
    .qty-input {
        width: 70px;
        padding: 0.5rem 0.35rem;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        text-align: center;
    }

    /* বাটন ও অ্যাকশন স্টাইল */
    .cart-actions-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 25px;
        padding: 0;
    }

    .btn-update {
        padding: 10px 20px;
        border-radius: 8px;
        border: 1px solid #ccc;
        background: #f3f4f6;
        color: #111827;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .btn-update:hover {
        background: #e5e7eb;
    }

    .btn-checkout {
        padding: 12px 24px;
        border-radius: 8px;
        border: none;
        background: #111827;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: background 0.3s ease;
    }
    .btn-checkout:hover {
        background: #1f2937;
    }
    
    /* টোটাল রো স্টাইল */
    .subtotal-row th, .subtotal-row td {
        font-weight: 700;
        font-size: 1.1rem;
        padding: 1.25rem;
        background: #f9fafb;
        border-top: 1px solid #e5e7eb;
    }

    /* Remove বাটন স্টাইল */
    .btn-remove {
        border: none;
        background: transparent;
        cursor: pointer;
        color: #dc2626;
        font-size: 1.2rem;
        transition: color 0.3s ease;
    }
    .btn-remove:hover {
        color: #b91c1c;
    }

  </style>
</head>
<body>
<header class="header" id="header">
  <nav class="nav container">
    <div class="nav__data">
      <a href="shop.php" class="nav__logo">Joarder <span>Mart</span></a>
    </div>
    <div class="nav__menu" id="nav-menu">
      <ul class="nav__list">
        <li><a href="shop.php" class="nav__link">Shop</a></li>
        <li><a href="cart.php" class="nav__link">Cart (<?php echo cart_count(); ?>)</a></li>
        
        <?php if ($is_logged_in): ?>
          <?php if ($is_admin): ?>
              <li><a href="dashboard.php" class="nav__link">Dashboard</a></li>
          <?php endif; ?>
          <li>
              <a href="logout.php" class="logout-pill-btn">
                  Logout
              </a>
          </li>
        <?php else: ?>
          <li><a href="index.php" class="nav__link">Login / Register</a></li>
        <?php endif; ?>
        
      </ul>
    </div>
  </nav>
</header>

<main class="main">
  <section class="section container">
    <header class="section__title">
      <h1>Your Cart</h1>
    </header>

    <?php if (!$items): ?>
      <p style="text-align:center;">Your cart is empty.</p>
      <p style="text-align:center;"><a href="shop.php" style="color:#2563eb;">Back to shop</a></p>
    <?php else: ?>
      <form method="post" action="update_cart.php">
        <div class="cart-card" style="overflow-x:auto;">
          <table class="modern-table">
            <thead>
              <tr>
                <th style="width:50%;">Product</th>
                <th style="width:15%; text-align:center;">Price</th>
                <th style="width:15%; text-align:center;">Qty</th>
                <th style="width:15%; text-align:center;">Total</th>
                <th style="width:5%; text-align:center;"></th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td>
                    <?php echo htmlspecialchars($item['name']); ?>
                  </td>
                  <td style="text-align:center;">
                    <?php echo number_format($item['price'], 2); ?> ৳
                  </td>
                  <td style="text-align:center;">
                    <input type="number" name="qty[<?php echo $item['id']; ?>]" min="0" value="<?php echo $item['cart_qty']; ?>" class="qty-input" />
                  </td>
                  <td style="text-align:center;">
                    <?php echo number_format($item['line_total'], 2); ?> ৳
                  </td>
                  <td style="text-align:center;">
                    <button type="submit" name="remove" value="<?php echo $item['id']; ?>" class="btn-remove">✕</button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr class="subtotal-row">
                <th colspan="3" style="text-align:right;">Subtotal</th>
                <td colspan="2" style="text-align:center;">
                  <?php echo number_format($subtotal, 2); ?> ৳
                </td>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="cart-actions-footer">
          <button type="submit" name="update" value="1" class="btn-update">
            Update Cart
          </button>
          <a href="checkout.php" class="btn-checkout">
            Proceed to Checkout
          </a>
        </div>
      </form>
    <?php endif; ?>
  </section>
</main>
<script src="assets/jm/js/main.js"></script>
</body>
</html>