<?php
// ১. সেশন স্টার্ট যোগ করা হয়েছে
session_start();
require_once "db.php";
require_once "cart_functions.php";

$cart = cart_get();
if (!$cart) {
    header("Location: shop.php");
    exit;
}

$ids = array_keys($cart);
$placeholders = implode(',', array_fill(0, count($ids), '?'));

$sql = "SELECT * FROM items WHERE id IN ($placeholders)";
$stmt = $conn->prepare($sql);
$stmt->execute($ids);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$subtotal = 0.0;
foreach ($items as &$item) {
    $qty = $cart[$item['id']] ?? 0;
    $lineTotal = $qty * (float) $item['price'];
    $item['cart_qty'] = $qty;
    $item['line_total'] = $lineTotal;
    $subtotal += $lineTotal;
}
unset($item);

// লগইন স্ট্যাটাস চেক করা (নেভিগেশনের জন্য)
$is_logged_in = isset($_SESSION['user']);
$is_admin = $is_logged_in && (($_SESSION['user']['role'] ?? '') === 'admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Checkout – Joarder Mart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/jm/css/styles.css" />
  
  <style>
    /* ------------------------------------------- */
    /* *** COMMON MODERN STYLES (Navbar & Layout) *** */
    /* ------------------------------------------- */
    
    /* Navbar Pill Shape (Shop/Cart/Checkout-এর জন্য) */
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
    .logout-pill-btn { background: #dc2626 !important; color: #ffffff !important; padding: 8px 18px !important; border-radius: 999px; font-weight: 600; margin-left: 15px; }

    /* --- CHECKOUT SPECIFIC STYLES --- */
    
    /* কাস্টম গ্রিড লেআউট */
    .checkout-grid {
        display:grid; 
        gap:2rem; 
        grid-template-columns:minmax(0,2fr) minmax(0,1.3fr); /* ফর্ম বামে বড়, সামারি ডানে ছোট */
        max-width: 1000px;
        margin: 0 auto;
    }

    /* ফর্ম স্টাইল */
    .customer-form label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.3rem;
        font-size: 0.95rem;
    }
    .customer-form input[type="text"],
    .customer-form textarea {
        width: 100%;
        padding: 10px 14px;
        border-radius: 8px; /* ফর্ম ইনপুটের কোণা */
        border: 1px solid #d1d5db;
        font-size: 1rem;
        margin-bottom: 1.25rem;
        background: #f9fafb;
    }
    .customer-form textarea {
        resize: vertical;
        min-height: 100px;
    }
    
    /* প্লেস অর্ডার বাটন */
    .btn-place-order {
        margin-top:0.5rem; 
        padding:12px 24px; 
        border-radius:8px; 
        border:none; 
        background:#111827; 
        color:#fff; 
        cursor:pointer;
        font-weight: 600;
        font-size: 1rem;
        transition: background 0.3s ease;
    }
    .btn-place-order:hover {
        background: #1f2937;
    }

    /* অর্ডার সামারি কার্ড স্টাইল */
    .order-summary-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.06);
        border: 1px solid #e0e0e0;
        padding: 25px;
    }
    .order-summary-card h2 {
        margin-top: 0;
        border-bottom: 1px solid #f3f4f6;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
    
    /* আইটেম লিস্ট স্টাইল */
    .item-list {
        list-style:none; 
        padding:0; 
        margin:0 0 1.5rem; 
    }
    .item-list li {
        display:flex; 
        justify-content:space-between; 
        padding:.6rem 0; 
        border-bottom:1px solid #f3f4f6;
        font-size: 0.95rem;
    }
    .item-list li span:last-child {
        font-weight: 600;
        color: #111827;
    }
    
    /* টোটাল স্টাইল */
    .total-summary {
        font-weight:700;
        font-size: 1.2rem;
        display: flex;
        justify-content: space-between;
        border-top: 1px solid #e5e7eb;
        padding-top: 10px;
    }

    @media (max-width: 1024px) {
        .checkout-grid {
            grid-template-columns: 1fr; /* মোবাইল/ছোট স্ক্রিনে সিঙ্গেল কলাম */
        }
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
    <div class="checkout-grid">
      
      <div>
        <h2>Customer Details</h2>
        <form action="place_order.php" method="post" class="customer-form">
          <label>
            Name
            <input type="text" name="customer_name" required />
          </label>
          <label>
            Phone
            <input type="text" name="customer_phone" required />
          </label>
          <label>
            Address
            <textarea name="customer_address" rows="4" required></textarea>
          </label>
          
          <button type="submit" class="btn-place-order">
            Place Order
          </button>
        </form>
      </div>

      <aside class="order-summary-card">
        <h2>Order Summary</h2>
        
        <ul class="item-list">
          <?php foreach ($items as $item): ?>
            <li>
              <span><?php echo htmlspecialchars($item['name']); ?> × <?php echo $item['cart_qty']; ?></span>
              <span><?php echo number_format($item['line_total'], 2); ?> ৳</span>
            </li>
          <?php endforeach; ?>
        </ul>
        
        <p class="total-summary">
          <span>Total</span>
          <span><?php echo number_format($subtotal, 2); ?> ৳</span>
        </p>
      </aside>
      
    </div>
  </section>
</main>
<script src="assets/jm/js/main.js"></script>
</body>
</html>