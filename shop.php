<?php
session_start();
require_once "db.php";
require_once "cart_functions.php";

// Load categories
$categoryStmt = $conn->query("SELECT id, name FROM categories ORDER BY name");
$categories   = $categoryStmt->fetchAll(PDO::FETCH_ASSOC);

// Filters
$search     = trim($_GET['q'] ?? '');
$categoryId = (int) ($_GET['category'] ?? 0);

$sql = "SELECT items.*, categories.name AS category_name
        FROM items
        LEFT JOIN categories ON categories.id = items.category_id
        WHERE 1=1";
$params = [];

if ($categoryId > 0) {
    $sql .= " AND items.category_id = :category_id";
    $params[':category_id'] = $categoryId;
}

if ($search !== '') {
    $sql .= " AND items.name LIKE :search";
    $params[':search'] = '%' . $search . '%';
}

$sql .= " ORDER BY items.created_at DESC";

$stmt  = $conn->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$is_logged_in = isset($_SESSION['user']);
$is_admin = $is_logged_in && (($_SESSION['user']['role'] ?? '') === 'admin');

// ডেমো ইমেজ URL ম্যাপ করা
// ডেমো ইমেজ URL ম্যাপ করা
function getDemoImageUrl(string $itemName): string {
    $lowerName = strtolower($itemName);
    $basePath = "assets/jm/images/"; // মূল ইমেজ ফোল্ডার পাথ

    // 💡 নতুন ৬টি স্টেশনারি আইটেমগুলির জন্য ম্যাপ করা:
    if (str_contains($lowerName, 'pen box')) {
        return $basePath . "pen_box.jpg";
    } elseif (str_contains($lowerName, 'stapler')) {
        return $basePath . "stapler.jpg";
    } elseif (str_contains($lowerName, 'eraser')) {
        return $basePath . "eraser.jpg";
    } elseif (str_contains($lowerName, 'pencil')) {
        return $basePath . "pencil.jpg";
    } elseif (str_contains($lowerName, 'scale')) {
        return $basePath . "scale.jpg";
    } elseif (str_contains($lowerName, 'marker')) {
        return $basePath . "marker.jpg";
    } 
    
    // পূর্বের বিদ্যমান আইটেমগুলির ম্যাপ করা:
    elseif (str_contains($lowerName, 'tablet')) {
        return $basePath . "tablet.jpg";
    } elseif (str_contains($lowerName, 'wireless headphones')) {
        return $basePath . "Wireless Headphones.jpg";
    } elseif (str_contains($lowerName, 'power bank')) {
        return $basePath . "Power Bank.jpg";
    } elseif (str_contains($lowerName, 'mouse') || str_contains($lowerName, 'gaming mouse')) {
        return $basePath . "mouse.jpg";
    } elseif (str_contains($lowerName, 'laptop')) {
        return $basePath . "laptop.jpg";
    } elseif (str_contains($lowerName, 'smartphone') || str_contains($lowerName, 'phone')) {
        return $basePath . "phn.jpg";
    } elseif (str_contains($lowerName, 'notebook')) {
        return $basePath . "notebook.jpg";
    } elseif (str_contains($lowerName, 'pen')) {
        // 'Blue Pen'-এর জন্য
        return $basePath . "pen.jpg";
    } 
    
    // Groceries/Rice-এর জন্য ফলব্যাক
    elseif (str_contains($lowerName, 'rice') || str_contains($lowerName, 'groceries')) {
        return "https://picsum.photos/seed/rice/400/300";
    }
    
    // অন্য সব আইটেমের জন্য ডিফল্ট ফলব্যাক
    return "https://picsum.photos/seed/product/400/300";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Shop – Joarder Mart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/jm/css/styles.css" />
  
  <style>
    /* ------------------------------------------- */
    /* *** MODERN LIGHT-THEME NAVBAR (Pill Shape) *** */
    /* ------------------------------------------- */
    
    .header {
        background: transparent !important;
        padding: 20px 0 0; 
        border-bottom: none !important;
    }
    .nav.container {
        max-width: fit-content !important;
        margin: 0 auto;
        background: #ffffff !important;
        color: #111827;
        border-radius: 999px;
        padding: 0 10px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 55px;
    }
    .nav__data {
        display: flex;
        align-items: center;
        padding-left: 10px;
        margin-right: 15px;
    }
    .nav__logo {
        font-size: 1.4rem !important; 
        font-weight: 700;
        color: #111827 !important;
    }
    .nav__logo span {
        color: #4CAF50;
    }
    .nav__list {
        list-style: none;
        display: flex;
        gap: 8px;
        align-items: center;
        padding: 0;
        margin: 0;
    }
    .nav__list li {
        line-height: 55px;
    }
    .nav__link {
        text-decoration: none;
        color: #374151 !important;
        font-size: 0.9rem;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 999px;
        transition: background 0.3s ease, color 0.3s ease;
    }
    .nav__link:hover {
        background: #f3f4f6;
        color: #111827 !important;
    }
    
    /* পরিবর্তন ১: USER/LOGOUT PILL কে RED Logout বাটনে রূপান্তর করা */
    .logout-pill-btn {
        background: #dc2626 !important; /* Red background for Logout */
        color: #ffffff !important; 
        padding: 8px 18px !important;
        border-radius: 999px;
        font-weight: 600;
        margin-left: 15px;
        text-decoration: none;
        transition: background 0.3s ease;
    }
    .logout-pill-btn:hover {
        background: #b91c1c !important;
    }
    
    /* Login/Register button */
    .nav__list a[href="index.php"] {
        color: #ffffff !important;
        background: #4CAF50; 
        padding: 8px 16px;
        border-radius: 999px;
    }

    /* ------------------------------------------- */
    /* *** MODERN FILTER BAR STYLES *** */
    /* ------------------------------------------- */
    .filter-bar {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 25px !important;
        padding: 10px 0;
    }
    .filter-bar select,
    .filter-bar input[type="text"] {
        padding: 10px 15px;
        border-radius: 8px; /* Square/Soft corners */
        border: 1px solid #d1d5db;
        background: #fff;
        font-size: 0.95rem;
        flex: 0 1 250px; /* Search input কে একটু চওড়া করা */
        transition: border-color 0.3s ease;
    }
    .filter-bar select:focus,
    .filter-bar input[type="text"]:focus {
        border-color: #2563eb; /* Blue focus accent */
        outline: none;
    }
    .filter-bar button[type="submit"] {
        padding: 10px 18px;
        border-radius: 8px;
        border: none;
        background: #2563eb; /* Blue button */
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
    }
    .filter-bar button[type="submit"]:hover {
        background: #1e40af;
    }

    /* ------------------------------------------- */
    /* *** MODERN CARD DESIGN *** */
    /* ------------------------------------------- */
    .modern-card {
        border-radius: 16px !important;
        border: 1px solid #e0e0e0 !important;
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.06);
        padding: 0 !important;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #ffffff;
    }
    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.1);
    }
    .card-image-container {
        width: 100%;
        height: 180px;
        overflow: hidden;
        border-bottom: 1px solid #f0f0f0;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .card-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .modern-card:hover .card-image-container img {
        transform: scale(1.05);
    }
    .card-info-content {
        padding: 1rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 140px;
    }
    .cart-action-group {
        margin-top: .75rem; 
        display:flex; 
        gap:.5rem; 
        align-items:center;
    }
    .cart-action-group input[type="number"] {
        width: 60px !important;
        padding: .45rem .45rem;
        border-radius: 8px;
        text-align: center;
        border: 1px solid #ccc;
    }
    .cart-action-group button {
        flex:1; 
        padding:.55rem .7rem; 
        border-radius: 8px;
        border:none; 
        background:#111827; 
        color:#fff; 
        font-weight: 600;
        font-size:.9rem; 
        cursor:pointer;
        transition: background 0.3s ease;
    }
    .cart-action-group button:hover {
        background: #1f2937;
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
          <?php if ($is_admin): ?>
              <li><a href="dashboard.php" class="nav__link">Dashboard</a></li>
          <?php endif; ?>
          
          <?php if ($is_logged_in): ?>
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
        <h1>Shop</h1>
        <p>Browse items and add to cart.</p>
      </header>
      
      <form method="get" class="filter-bar">
        <select name="category">
          <option value="0">All Categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId === (int)$cat['id'] ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($cat['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
        
        <input type="text" name="q" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>" />
        
        <button type="submit">Filter</button>
      </form>

      <div class="product-grid" style="display:grid; grid-template-columns:repeat(auto-fit,minmax(250px,1fr)); gap:1.5rem;">
        <?php if (!$items): ?>
          <p>No products found.</p>
        <?php else: ?>
          <?php foreach ($items as $item): ?>
            <article class="modern-card">
              
              <div class="card-image-container">
                <?php $imageUrl = getDemoImageUrl($item['name']); ?>
                <img src="<?php echo $imageUrl; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" />
              </div>

              <div class="card-info-content">
                <div>
                    <h3 style="margin:0 0 .35rem; font-size:1.1rem; color:#111827; font-weight:600;">
                      <?php echo htmlspecialchars($item['name']); ?>
                    </h3>
                    <p style="margin:0 0 .5rem; font-size:.9rem; color:#6b7280;">
                      <?php echo htmlspecialchars($item['category_name'] ?? 'Uncategorized'); ?>
                    </p>
                    <p style="margin:0; font-weight:700; font-size: 1.2rem; color: #10b981;">
                      <?php echo number_format($item['price'], 2); ?> ৳
                    </p>
                </div>
                
                <form action="add_to_cart.php" method="post">
                  <div class="cart-action-group">
                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>" />
                    <input type="number" name="qty" min="1" value="1" />
                    <button type="submit">
                      Add to Cart
                    </button>
                  </div>
                </form>

              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="footer__container container" style="text-align: center; padding: 20px 0; border-top: 1px solid #e0e0e0; margin-top: 40px;">
      <span>&copy; <?php echo date('Y'); ?> Joarder Mart Inventory</span>
    </div>
  </footer>

  <script src="assets/jm/js/main.js"></script>
</body>
</html>