<?php
// includes/navbar.php
if (session_status() === PHP_SESSION_NONE) session_start();
$fullname = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'Guest';
?>
<div class="navbar">
    <div>Hello, <?= esc($fullname); ?></div>
    <div>
        <a href="index.php">Home</a>
        <?php if (isLoggedIn()): ?>
            <a href="my_history.php">My History</a>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</div>

<style>
.navbar {
    background-color: #007BFF;
    color: #fff;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.navbar a {
    color: #fff;
    text-decoration: none;
    margin-left: 15px;
    font-weight: bold;
}
.navbar a:hover {
    text-decoration: underline;
}
</style>
