<?php
// public/order_items.php
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) {
    header("Location: login.php"); exit;
}
$order_id = (int)($_GET['order_id'] ?? 0);
$items = getOrderItems($order_id);
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Order Items</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<h2>Order #<?=esc($order_id)?> Items</h2>
<?php if(!$items): ?><p>No items.</p><?php else: ?>
<table>
<tr><th>Product</th><th>Qty</th><th>Price</th></tr>
<?php foreach($items as $it): ?>
<tr>
    <td><?=esc($it['product_name'])?></td>
    <td><?=esc($it['quantity'])?></td>
    <td>₱<?=number_format($it['price'],2)?></td>
</tr>
<?php endforeach;?>
</table>
<?php endif;?>
</body></html>
