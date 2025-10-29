<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

// // ✅ If accessed directly (not from index or register)
// $referer = $_SERVER['HTTP_REFERER'] ?? '';
// if (!str_contains($referer, 'index.php') && !str_contains($referer, 'register.php')) {
//     header('Location: /iLoveVet/index.php');
//     exit;
// }

// ✅ If already logged in → go to dashboard
if (isset($_SESSION['user']) && !empty($_SESSION['user']['id'])) {
    $role = $_SESSION['user']['role'] ?? '';
    switch ($role) {
        case 'admin':
            header('Location: /iLoveVet/pages/dashboard_admin.php');
            break;
        case 'staff':
            header('Location: /iLoveVet/pages/dashboard_staff.php');
            break;
        default:
            header('Location: /iLoveVet/pages/dashboard_user.php');
    }
    exit;
}



$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        // Redirect based on role
        if ($user['role'] === 'admin') {
            header('Location: dashboard_admin.php');
        } elseif ($user['role'] === 'staff') {
            header('Location: dashboard_staff.php');
        } else {
            header('Location: dashboard_user.php');
        }
        exit;
    } else {
        $errors[] = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - iLoveVet</title>
<link rel="stylesheet" href="/iLoveVet/assets/css/auth.css">
</head>
<body>
  <a href="/iLoveVet/index.php" class="back-btn">← Back to Home</a>
<div class="auth-container">
  <div class="auth-card">
    <h2>🐾 Welcome Back!</h2>
    <p class="subtitle">Login to manage your pet's health records</p>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-error">
        <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div>
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
      <div>
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit" class="btn-primary">Login</button>
    </form>

    <p class="switch-link">Don’t have an account? 
    <a href="register.php">Register</a>
    </p>

  </div>
</div>
</body>
</html>
