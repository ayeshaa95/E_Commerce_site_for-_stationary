<?php
require_once "auth.php";
require_once "db.php";

if (!is_admin()) {
    die("Only admin can access this page.");
}

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM items WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = $_POST['category_id'] ?: null;
    $qty = (int)($_POST['quantity'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);

    if ($name === '') {
        $error = "Item name is required.";
    } else {
        $stmt = $conn->prepare("UPDATE items
                                SET name = :name, category_id = :cid, quantity = :qty, price = :price
                                WHERE id = :id");
        $stmt->execute([
            ':name' => $name,
            ':cid'  => $category_id ?: null,
            ':qty'  => $qty,
            ':price'=> $price,
            ':id'   => $id,
        ]);

        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="page-center">
    <div class="card card-sm">
        <h2 class="card-title">Edit Item</h2>

        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" class="form">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>

            <label>Category</label>
            <select name="category_id">
                <option value="">-- None --</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo $c['id']; ?>"
                        <?php if ($item['category_id'] == $c['id']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="0"
                   value="<?php echo (int)$item['quantity']; ?>">

            <label>Price</label>
            <input type="number" step="0.01" name="price" min="0"
                   value="<?php echo htmlspecialchars($item['price']); ?>">

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>
