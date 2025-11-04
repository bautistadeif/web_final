<?php
require_once __DIR__ . '/../includes/db_connect.php';
session_start();

// Enable error display (for debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($fullname) || empty($email) || empty($password)) {
        $error = "All fields are required!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $error = "Email already exists!";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare("
                INSERT INTO users (fullname, email, password, role, date_created)
                VALUES (?, ?, ?, 'customer', NOW())
            ");
            
            try {
                if ($insert->execute([$fullname, $email, $hashedPassword])) {
                    $_SESSION['success'] = "Account created successfully! You can now login.";
                    header("Location: login.php");
                    exit;
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            } catch (PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - DeiGarage</title>
<style>
body {
    font-family: "Poppins", sans-serif;
    background: #0b0f1a;
    color: #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    margin: 0;
}
.form-container {
    background: #1a1a2e;
    padding: 40px;
    border-radius: 12px;
    width: 400px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.6);
}
h2 {
    text-align: center;
    color: #ff6600;
    margin-bottom: 20px;
}
input {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: none;
    border-radius: 6px;
    background: #222;
    color: #fff;
}
button {
    width: 100%;
    padding: 10px;
    border: none;
    background: #ff6600;
    color: #fff;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: #e65c00;
}
p {
    text-align: center;
}
a {
    color: #ff6600;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
.success {
    color: #00ff99;
    text-align: center;
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="form-container">
    <h2>Create Account</h2>
    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php elseif (!empty($_SESSION['success'])): ?>
        <p class="success"><?= htmlspecialchars($_SESSION['success']) ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>


