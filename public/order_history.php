<?php
// public/order_history.php
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}
$user_id = $_SESSION['user']['user_id'];
$orders = getOrdersByUser($user_id);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>My Orders</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<h2>My Orders</h2>
<?php if(!$orders): ?><p>No orders yet.</p><?php else: ?>
    <ul>
    <?php foreach($orders as $o): ?>
        <li>
            Order #<?=esc($o['order_id'])?> — <?=esc($o['status'])?> — ₱<?=number_format($o['total'] ?? 0,2)?>
            <a href="order_items.php?order_id=<?=esc($o['order_id'])?>">View</a>
        </li>
    <?php endforeach;?>
    </ul>
<?php endif;?>
</body></html>
