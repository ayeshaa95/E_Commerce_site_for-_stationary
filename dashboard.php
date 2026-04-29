<?php
require_once "auth.php";
require_once "db.php";


$currentUser   = $_SESSION['user'] ?? null;
$displayName   = '';
$displayRole   = '';

if (is_array($currentUser)) {
    $displayName = $currentUser['username'] ?? '';
    $displayRole = $currentUser['role'] ?? '';
} elseif (is_string($currentUser)) {
   
    $displayName = $currentUser;
}

// search & filter
$search      = trim($_GET['search'] ?? '');
$category_id = $_GET['category_id'] ?? '';

$sql = "SELECT items.*, categories.name AS category_name, u.username AS added_by_name
        FROM items
        LEFT JOIN categories ON items.category_id = categories.id
        LEFT JOIN users u ON items.added_by = u.id
        WHERE 1=1";

$params = [];

if ($search !== '') {
    $sql .= " AND items.name LIKE :search";
    $params[':search'] = '%' . $search . '%';
}
if ($category_id !== '') {
    $sql .= " AND items.category_id = :cid";
    $params[':cid'] = $category_id;
}

$sql .= " ORDER BY items.created_at DESC";

$stmt  = $conn->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Inventory System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <h1 class="logo">Inventory System</h1>
    <div class="topbar-right">
        <span class="user-label">
            Hello, <?php echo htmlspecialchars($displayName); ?>
            (<?php echo htmlspecialchars($displayRole); ?>)
        </span>
        <a href="logout.php" 
            style="
                background:#dc2626;
                color:#fff;
                padding:6px 14px;
                border-radius:6px;
                font-size:14px;
                text-decoration:none;
                display:inline-block;
            "
            >Logout</a>

    </div>
</header>

<main class="container">
    <section class="toolbar">
        <form class="filter-form" method="get">
            <input type="text" name="search" placeholder="Search items..."
                   value="<?php echo htmlspecialchars($search); ?>">
            <select name="category_id">
                <option value="">All Categories</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo $c['id']; ?>"
                        <?php if ($category_id == $c['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        </form>

        <?php if (is_admin()): ?>
            <div class="toolbar-actions">
                <a href="orders.php" class="btn btn-primary btn-sm">Order List</a>
                <a href="add_item.php" class="btn btn-primary btn-sm">+ Add Item</a>
                <a href="add_category.php" class="btn btn-secondary btn-sm">+ Add Category</a>
            </div>
        <?php endif; ?>
    </section>

    <section class="card">
        <h2 class="card-title">Items</h2>
        <div class="table-responsive">
            <table>
                <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Added By</th>
                    <th>Date</th>
                    <?php if (is_admin()): ?><th>Action</th><?php endif; ?>
                </tr>
                </thead>
                <tbody>
                <?php if (!$items): ?>
                    <tr>
                        <td colspan="<?php echo is_admin() ? 8 : 7; ?>">No items found.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($items as $i => $row): ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?></td>
                        <td><?php echo (int)$row['quantity']; ?></td>
                        <td><?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo htmlspecialchars($row['added_by_name'] ?? 'System'); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>

                        <?php if (is_admin()): ?>
                            <td>
                                <a href="edit_item.php?id=<?php echo $row['id']; ?>" class="link">Edit</a> |
                                <a href="delete_item.php?id=<?php echo $row['id']; ?>"
                                   class="link link-danger"
                                   onclick="return confirm('Delete this item?');">
                                    Delete
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
