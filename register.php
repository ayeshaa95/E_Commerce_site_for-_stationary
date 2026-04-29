<?php
session_start();
require_once "db.php"; 

$name = $email = '';
$error = '';

// Check if user is already logged in
if (isset($_SESSION['user'])) {
    // Admin goes to dashboard, regular user goes to shop
    if (($_SESSION['user']['role'] ?? '') === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: shop.php");
    }
    exit;
}

// 1. Handle Registration Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    
    // Validation Logic
    if (empty($name) || empty($email) || empty($pass) || empty($pass2)) {
        $error = "All fields are required.";
    } elseif ($pass !== $pass2) {
        $error = "Passwords do not match.";
    } elseif (strlen($pass) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = "An account with this email already exists.";
        } else {
            $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
            $role = 'user'; 

            // Insert new user into the database
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) 
                                    VALUES (:name, :email, :password, :role)");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashed_password,
                ':role' => $role,
            ]);

            // Auto log in
            $_SESSION['user'] = [
                'id' => $conn->lastInsertId(),
                'username' => $name,
                'email' => $email,
                'role' => $role
            ];
            
            header("Location: shop.php"); // Redirect regular user to shop
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | Joarder Mart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="assets/style.css"> 
    
    <style>
        body {
            background: linear-gradient(135deg, #e0f7fa, #b2ebf2);
            font-family: system-ui, sans-serif;
        }
        .page-center {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(8px); 
            width: 100%;
            max-width: 440px;
            text-align: center;
        }
        
        .header-icon {
            font-size: 2rem;
            color: #111827;
            margin-bottom: 0.5rem;
            display: inline-block;
        }
        
        .card-title {
            font-size: 1.8rem;
            margin: 0.25rem 0 0.5rem;
            font-weight: 700;
        }
        
        /* Joarder Mart ব্র্যান্ডিং স্টাইল */
        .brand-logo {
            font-size: 1.2rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.75rem;
        }
        .brand-logo span {
            color: #4CAF50; /* Accent color */
        }
        
        .card p {
            color: #6b7280;
            margin-bottom: 2rem;
        }

        .form input,
        .form select,
        .form textarea {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            font-size: 1rem;
            margin-bottom: 1rem;
            background: #f9fafb;
            
        }
        .form label { display: none; }

        .btn-primary {
            background: #111827;
            color: #fff;
            padding: 14px 1.5rem;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            width: 100%;
            transition: background 0.3s ease;
            margin-top: 1rem;
        }
        .btn-primary:hover {
            background: #374151;
        }
        
        .auth-switch {
            margin-top: 1.5rem;
            font-size: 0.9rem;
            color: #6b7280;
        }
        .auth-switch a {
            color: #111827;
            font-weight: 600;
            text-decoration: none;
        }
        .alert {
             background: #ffecb3;
             border-color: #ffb300;
             color: #111;
        }
    </style>
</head>
<body>
<div class="page-center">
    <div class="card">
        
        <span class="header-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
        </span>
        
        <div class="brand-logo">
            Register for Joarder <span>Mart</span>
        </div>

        <h2 class="card-title">Create Account</h2>
        <p>Start your inventory management journey now. For free.</p>

        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="post" class="form">
            <input type="text" name="name" placeholder="Full Name" required value="<?php echo htmlspecialchars($name); ?>">

            <input type="email" name="email" placeholder="Email" required value="<?php echo htmlspecialchars($email); ?>">

            <input type="password" name="password" placeholder="Password (min 6 chars)" required>
            
            <input type="password" name="password2" placeholder="Confirm Password" required>

            <button type="submit" class="btn btn-primary">Get Started</button>
        </form>

        <div class="auth-switch">
            Already have an account? <a href="index.php">Sign In</a>
        </div>
    </div>
</div>
</body>
</html>