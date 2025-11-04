<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];
$orders = getOrdersByUser($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My History - DeiGarage</title>
<style>
:root {
    --bg:#1a1a2e;
    --card:#1f1f3e;
    --accent:#ff6600;
    --text:#ddd;
    --text-muted:#bbb;
    --hover-card:#282844;
}
* {box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',Arial,sans-serif;}
body {background:var(--bg);color:var(--text);}
.header {position:sticky;top:0;display:flex;justify-content:space-between;align-items:center;padding:16px 28px;background:linear-gradient(90deg,#0f1724,#11131a);box-shadow:0 2px 6px rgba(0,0,0,0.4);}
.header .brand {font-weight:700;color:var(--accent);font-size:22px;}
.nav-bar {display:flex;align-items:center;gap:16px;}
.nav-bar a {color:var(--text-muted);text-decoration:none;font-size:14px;}
.nav-bar a:hover {color:var(--accent);}
.nav-bar .small {font-size:14px;color:#fff;margin-right:12px;}
.container {padding:28px; max-width:1000px; margin:0 auto;}
h1 {color:var(--accent); margin-bottom:20px;}
.order {margin-bottom:30px; background:var(--card); padding:16px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.4);}
.order-date {font-weight:bold; margin-bottom:12px; color:#fff;}
table {width:100%; border-collapse:collapse;}
th, td {padding:12px 15px; text-align:left; color:var(--text);}
th {background:var(--accent); color:#fff;}
tbody tr:nth-child(even) {background:#282844;}
tfoot td {font-weight:bold; background:#1f1f3e;}
.empty {color:var(--text-muted); font-size:16px; padding:12px;}
@media(max-width:768px) {.nav-bar {flex-direction:column;gap:8px;} .header {padding:12px 16px;}}
</style>
</head>
<body>

<header class="header">
    <div class="brand">DeiGarage</div>
    <nav class="nav-bar">
        <span class="small">Hello, <?= esc($fullname); ?></span>
        <a href="index.php">Home</a>
        <a href="my_history.php">My History</a>
        <a href="cart.php">Cart</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h1>My Purchases / Order History</h1>

    <?php if (empty($orders)): ?>
        <p class="empty">You have no orders yet.</p>
    <?php else: ?>
        <?php foreach ($orders as $order):
            $items = getOrderItems($order['order_id']);
            $total = 0;
        ?>
            <div class="order">
                <div class="order-date">
                    Order #<?= $order['order_id']; ?> - <?= date('F j, Y, g:i a', strtotime($order['order_date'])); ?> - Status: <?= esc($order['status']); ?>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                        ?>
                        <tr>
                            <td><?= esc($item['product_name']); ?></td>
                            <td>₱<?= number_format($item['price'], 2); ?></td>
                            <td><?= $item['quantity']; ?></td>
                            <td>₱<?= number_format($subtotal, 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total</td>
                            <td>₱<?= number_format($total, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
