<?php
// public/admin_order_history.php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) {
    header("Location: login.php"); exit;
}
$order_id = (int)($_GET['order_id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $order_id) {
    $status = $_POST['status'] ?? 'Pending';
    updateOrderStatus($order_id, $status);
    header("Location: admin_order_history.php?order_id={$order_id}&updated=1");
    exit;
}
$orderRow = null;
if ($order_id) {
    $stmt = $pdo->prepare("SELECT o.*, u.fullname, u.email FROM orders o JOIN users u ON o.user_id = u.user_id WHERE o.order_id = ?");
    $stmt->execute([$order_id]);
    $orderRow = $stmt->fetch();
    $items = getOrderItems($order_id);
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Admin - Order #<?=esc($order_id)?></title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<?php if(!$orderRow): ?>
    <p>Order not found.</p>
<?php else: ?>
    <h2>Order #<?=esc($orderRow['order_id'])?></h2>
    <p>Customer: <?=esc($orderRow['fullname'])?> (<?=esc($orderRow['email'])?>)</p>
    <p>Total: ₱<?=number_format($orderRow['total'] ?? 0,2)?></p>
    <form method="post">
        <label>Status:
            <select name="status">
                <?php foreach(['Pending','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
                    <option value="<?=$s?>" <?=($orderRow['status']==$s)?'selected':''?>><?=$s?></option>
                <?php endforeach;?>
            </select>
        </label>
        <button type="submit">Update</button>
    </form>
    <h3>Items</h3>
    <ul>
    <?php foreach($items as $it): ?>
        <li><?=esc($it['product_name'])?> x <?=esc($it['quantity'])?> — ₱<?=number_format($it['price'],2)?></li>
    <?php endforeach;?>
    </ul>
<?php endif;?>
</body></html>
