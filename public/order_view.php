<?php
// public/order_view.php
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) header("Location: login.php");

$order_id = (int)($_GET['order_id'] ?? 0);

// Handle cancel request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    global $pdo;
    // Only cancel pending orders
    $stmt = $pdo->prepare("UPDATE orders SET status='Cancelled' WHERE order_id=? AND user_id=? AND status='Pending'");
    $stmt->execute([$order_id, $_SESSION['user_id']]);
    header("Location: order_view.php?order_id=$order_id&cancelled=1");
    exit;
}

$order_items = getOrderItems($order_id);
$orders = getOrdersByUser($_SESSION['user_id']);
$order = null;
foreach($orders as $o){
    if($o['order_id'] == $order_id){
        $order = $o;
        break;
    }
}
if(!$order){
    die("Order not found or you don't have access.");
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Order #<?=esc($order_id)?> - DeiGarage</title>
<style>
:root{
    --bg:#1a1a2e;
    --card:#1f1f3e;
    --accent:#ff6600;
    --text:#ddd;
    --text-muted:#bbb;
    --hover-card:#282844;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',Arial,sans-serif;}
body{background:var(--bg);color:var(--text);}
.container{padding:28px; max-width:900px; margin:0 auto;}
.header{
    position: sticky;
    top:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 28px;
    background:linear-gradient(90deg,#0f1724,#11131a);
    box-shadow:0 2px 6px rgba(0,0,0,0.4);
}
.header .brand{font-weight:700;color:var(--accent);font-size:22px;}
.nav-bar a{color:var(--text-muted);text-decoration:none;margin-left:16px;transition:0.3s;}
.nav-bar a:hover{color:var(--accent);}

h2{color:var(--accent);margin-bottom:16px;}
.back-btn{
    display:inline-block;
    margin-bottom:16px;
    padding:6px 12px;
    background:var(--accent);
    color:#fff;
    border-radius:6px;
    text-decoration:none;
    transition:0.3s;
}
.back-btn:hover{background:#ff8533;}

.table{width:100%;border-collapse:collapse;margin-top:12px;}
.table th, .table td{padding:12px;border-bottom:1px solid #2b2b4a;color:#ccc;text-align:left;}
.table th{color:#fff;}
.table tr:hover{background:var(--hover-card);}

.total{font-weight:700;margin-top:12px;color:#fff;font-size:16px;}
.status{margin-top:6px;color:var(--accent);font-weight:600;}

.cancel-btn{
    background:#cc3333;
    color:#fff;
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    margin-top:12px;
    transition:0.3s;
}
.cancel-btn:hover{background:#ff5555;}

.alert-success{
    background:#004400;
    color:#b6ffb6;
    padding:10px 14px;
    border-radius:6px;
    margin-bottom:16px;
    text-align:center;
}

@media(max-width:600px){
    .container{padding:16px;}
    .table th,.table td{padding:8px;}
}
</style>
</head>
<body>

<header class="header">
  <div class="brand">DeiGarage</div>
  <nav class="nav-bar">
    <a href="orders.php">My Orders</a>
    <a href="cart.php">Cart</a>
    <a href="index.php">Shop</a>
  </nav>
</header>

<div class="container">
  <a href="orders.php" class="back-btn">← Back</a>

  <h2>Order #<?=esc($order_id)?></h2>
  <div class="status">Status: <?=esc($order['status'])?></div>
  <div class="status">Ordered on: <?=esc($order['order_date'])?></div>

  <?php if(isset($_GET['cancelled'])): ?>
    <div class="alert-success">Order has been cancelled.</div>
  <?php endif; ?>

  <?php if(empty($order_items)): ?>
    <p class="text-muted">No items found for this order.</p>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php $total=0; foreach($order_items as $item): 
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
        ?>
        <tr>
          <td><?=esc($item['product_name'])?></td>
          <td>₱<?=number_format($item['price'],2)?></td>
          <td><?=esc($item['quantity'])?></td>
          <td>₱<?=number_format($subtotal,2)?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p class="total">Total: ₱<?=number_format($total,2)?></p>

    <?php if($order['status'] === 'Pending'): ?>
      <form method="post">
        <button type="submit" name="cancel_order" class="cancel-btn" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</button>
      </form>
    <?php endif; ?>
  <?php endif; ?>
</div>

</body>
</html>
