<?php
require_once __DIR__ . '/../includes/db_connect.php';
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($email === '' || $pass === '') {
        $errors[] = "Email and password are required.";
    } else {
        // get user from DB
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($pass, $user['password'])) {
            $errors[] = "Invalid email or password.";
        } else {
            // login user
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            // redirect by role
            if ($user['role'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        }
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - DeiGarage</title>
<style>
:root{--bg:#1a1a2e;--card:#1f1f3e;--accent:#ff6600;color-scheme:dark}
body{margin:0;font-family:Poppins,Arial;background:var(--bg);color:#ddd;display:flex;align-items:center;justify-content:center;height:100vh}
.login-card{background:var(--card);padding:28px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.6);width:360px}
.header{display:flex;align-items:center;gap:12px;margin-bottom:16px}
.logo{font-weight:700;color:var(--accent);font-size:20px}
.input{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #2b2b4a;background:#0f1724;color:#ddd}
.btn{width:100%;padding:10px;border-radius:8px;border:none;background:var(--accent);color:#fff;font-weight:600;cursor:pointer}
.info{margin-top:12px;font-size:13px;color:#bbb;text-align:center}
a.link{color:var(--accent);text-decoration:none}
.error{background:#3a1a1a;padding:8px;border-radius:6px;color:#ffd6d6;margin-bottom:10px;text-align:center}
</style>
</head>
<body>
<div class="login-card">
  <div class="header"><div class="logo">DeiGarage</div></div>
  <h3 style="margin:0 0 6px 0;color:#fff">Sign in</h3>
  <?php if(!empty($errors)): ?>
    <div class="error"><?= htmlspecialchars(implode('<br>', $errors)) ?></div>
  <?php endif;?>
  <form method="post" novalidate>
    <input class="input" name="email" type="email" placeholder="Email" required value="<?= htmlspecialchars($email ?? '') ?>">
    <input class="input" name="password" type="password" placeholder="Password" required>
    <button class="btn" type="submit">Login</button>
  </form>
  <div class="info">Don't have an account? <a class="link" href="register.php">Register</a></div>
</div>
</body>
</html>
