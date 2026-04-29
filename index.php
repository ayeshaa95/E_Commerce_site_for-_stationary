<?php
// যদি আপনার লগইন লজিক login.php-তে না থেকে index.php-তে থাকে, তবে এই অংশটি ব্যবহার করুন।
session_start();
require_once "db.php";

$error = $_GET['msg'] ?? '';

// যদি ইউজার লগইন করে থাকে
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: dashboard.php");
    } else {
        header("Location: shop.php");
    }
    exit;
}

// লগইন POST রিকোয়েস্ট হ্যান্ডেল করা (যদি login.php ব্যবহার না করেন)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Email and password required.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userRow && password_verify($password, $userRow['password'])) {
            $_SESSION['user'] = [
                'id'       => (int)$userRow['id'],
                'username' => $userRow['username'],
                'email'    => $userRow['email'],
                'role'     => $userRow['role'],
            ];

            if ($userRow['role'] === 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: shop.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In | Joarder Mart</title>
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
        
        /* নতুন CSS: লোগো স্টাইলিং */
        .brand-logo {
            font-size: 1.2rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.75rem;
        }
        .brand-logo span {
            color: #4CAF50; /* Joarder Mart-এর অ্যাকসেন্ট কালার */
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
        
        /* Forgot Password Link */
        .forgot-pass {
            display: block;
            text-align: right;
            font-size: 0.85rem;
            margin-top: -10px;
            margin-bottom: 1rem;
        }
        .forgot-pass a {
            color: #6b7280;
            text-decoration: none;
        }
        
        /* Social Login Buttons */
        .social-login {
            margin-top: 1.5rem;
            text-align: center;
        }
        .social-icon {
            display: inline-block;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid #d1d5db;
            margin: 0 5px;
            line-height: 40px;
            font-size: 1.2rem;
            color: #6b7280;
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
            Log in to Joarder <span>Mart</span>
        </div>

        <h2 class="card-title">Sign in with email</h2>
        <?php if (!empty($error)): ?>
            <div class="alert"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <form method="post" class="form" action="index.php"> 
            
            <div style="position: relative;">
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div style="position: relative;">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <span class="forgot-pass">
                <a href="#">Forgot password?</a>
            </span>

            <button type="submit" class="btn btn-primary">Get Started</button>
        </form>
        
        <p style="margin: 1.5rem 0 1rem; color: #374151; font-size: 0.9rem;">Or sign in with</p>
        
        <div class="social-login">
            <span class="social-icon">G</span>
            <span class="social-icon">f</span>
            <span class="social-icon"></span>
        </div>

        <div class="auth-switch">
            Don't have an account? <a href="register.php">Register here</a>
        </div>
    </div>
</div>
</body>
</html>