<?php
require_once "auth.php";
require_once "db.php";

if (!is_admin()) {
    die("Only admin can access this page.");
}

$cats = $conn->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$name = $category_id = $qty = $price = ''; // Initialization for form re-population

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category_id = $_POST['category_id'] ?: null;
    $qty = (int)($_POST['quantity'] ?? 0);
    $price = (float)($_POST['price'] ?? 0);

    if ($name === '') {
        $error = "Item name is required.";
    } else {
        // --- 💡 পরিবর্তন: $user অ্যারে কিনা এবং ID আছে কিনা তা নিশ্চিত করা ---
        // যদি $user অ্যারে হয় এবং তাতে 'id' থাকে, তবে id ব্যবহার করো; অন্যথায় NULL ব্যবহার করো।
        $added_by_id = null;
        if (is_array($user) && isset($user['id'])) {
            $added_by_id = $user['id'];
        }
        // ------------------------------------------------------------------
        
        $stmt = $conn->prepare("INSERT INTO items (name, category_id, quantity, price, added_by)
                                VALUES (:name, :cid, :qty, :price, :added_by)");
        $stmt->execute([
            ':name' => $name,
            ':cid'  => $category_id ?: null,
            ':qty'  => $qty,
            ':price'=> $price,
            ':added_by' => $added_by_id, // $added_by_id ব্যবহার করা হয়েছে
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
    <title>Add Item</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
    
    <style>
        body { background: #f3f4f6; } /* হালকা ব্যাকগ্রাউন্ড */
        .page-center { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
        .card {
            background: #ffffff; 
            border-radius: 16px; 
            padding: 2rem; 
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); 
            width: 100%;
            max-width: 420px;
        }
        .card-title { font-size: 1.6rem; margin: 0 0 1.5rem; }
        .form label { font-size: 0.9rem; font-weight: 600; margin-bottom: 0.3rem; display: block; }
        .form input, .form select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            font-size: 1rem;
            margin-bottom: 1rem;
            background: #f9fafb;
        }
        .btn-primary { background: #2563eb; color: #fff; padding: 10px 20px; border-radius: 8px; font-weight: 600; }
        .btn-secondary { background: #e5e7eb; color: #111827; padding: 10px 20px; border-radius: 8px; font-weight: 600; }
        .form { display: flex; flex-direction: column; }
        .alert { margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="page-center">
    <div class="card card-sm">
        <h2 class="card-title">Add New Item</h2>

        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" class="form">
            <label>Name</label>
            <input type="text" name="name" required value="<?php echo htmlspecialchars($name); ?>">

            <label>Category</label>
            <select name="category_id">
                <option value="">-- None --</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo $category_id === $c['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="0" value="<?php echo htmlspecialchars($qty); ?>">

            <label>Price</label>
            <input type="number" step="0.01" name="price" min="0" value="<?php echo htmlspecialchars($price); ?>">

            <div style="display:flex; gap:10px; margin-top: 15px;">
                <button type="submit" class="btn btn-primary" style="flex:1;">Save</button>
                <a href="dashboard.php" class="btn btn-secondary" style="flex:1;">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>