<?php
require_once "auth.php";
require_once "db.php";

if (!is_admin()) {
    die("Only admin can access this page.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '') {
        $error = "Category name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO categories (name, description)
                                VALUES (:name, :description)");
        $stmt->execute([
            ':name' => $name,
            ':description' => $desc,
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
    <title>Add Category</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="page-center">
    <div class="card card-sm">
        <h2 class="card-title">Add Category</h2>

        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" class="form">
            <label>Name</label>
            <input type="text" name="name" required>

            <label>Description</label>
            <textarea name="description" rows="3"></textarea>

            <button type="submit" class="btn btn-primary">Save</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
</body>
</html>
