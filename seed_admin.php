<?php
require_once "db.php";

$username = "Admin";
$email = "admin@example.com";
$plainPassword = "admin123"; // you will use this to login

$hash = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, email, password, role)
                        VALUES (:u, :e, :p, 'admin')");
$stmt->execute([
    ':u' => $username,
    ':e' => $email,
    ':p' => $hash,
]);

echo "Admin user created successfully.<br>";
echo "Email: " . htmlspecialchars($email) . "<br>";
echo "Password: " . htmlspecialchars($plainPassword) . "<br>";
echo "<a href='index.php'>Go to login</a>";
?>
