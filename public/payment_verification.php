<?php
// public/payment_verification.php
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) {
    header("Location: login.php");
    exit;
}
$order_id = (int)($_GET['order_id'] ?? 0);
$order_items = $order_id ? getOrderItems($order_id) : [];
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Payment Verification</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
    <header><a href="order_history.php">Back to orders</a></header>
    <main>
        <h2>Payment Verification — Order #<?=esc($order_id)?></h2>
        <p>We mock-verify payments here. If you used GCash or Bank Transfer, upload proof or mark as paid (for admin).</p>
        <ul>
        <?php foreach($order_items as $it): ?>
            <li><?=esc($it['product_name'])?> x <?=esc($it['quantity'])?> — ₱<?=number_format($it['price'],2)?></li>
        <?php endforeach;?>
        </ul>
        <p><a href="order_history.php">Go to Order History</a></p>
    </main>
</body>
</html>
