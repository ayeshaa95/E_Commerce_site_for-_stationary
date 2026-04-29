<?php
require_once "auth.php";
require_once "db.php";

if (!is_admin()) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Orders – Inventory</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/style.css" />
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <h2 class="sidebar-title">Inventory</h2>
    <nav class="sidebar-nav">
      <a href="dashboard.php" class="btn btn-secondary btn-sm">Dashboard</a>
      <a href="add_item.php" class="btn btn-secondary btn-sm">Add Item</a>
      <a href="add_category.php" class="btn btn-secondary btn-sm">Add Category</a>
      <a href="orders.php" class="active" class="btn btn-success btn-sm" >Orders</a>
      <a href="logout.php" style="
                background:#dc2626;
                color:#fff;
                padding:6px 14px;
                border-radius:6px;
                font-size:14px;
                text-decoration:none;
                display:inline-block;
            ">Logout</a>
    </nav>
  </aside>

  <main class="content">
    <header class="content-header">
      <h1>Orders</h1>
    </header>

    <section class="card">
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Total</th>
              <th>Status</th>
              <th>Placed At</th>
            </tr>
          </thead>
          <tbody>
          <?php if (!$orders): ?>
            <tr>
              <td colspan="6">No orders yet.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($orders as $order): ?>
              <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                <td><?php echo number_format($order['total_amount'], 2); ?> ৳</td>
                <td><?php echo htmlspecialchars($order['status']); ?></td>
                <td><?php echo htmlspecialchars($order['created_at']); ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
</body>
</html>
