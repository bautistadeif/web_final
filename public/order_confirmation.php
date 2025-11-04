<?php
// public/order_confirmation.php
require_once __DIR__ . '/../includes/functions.php';
if(!isLoggedIn()) header("Location: login.php");

$order_id = $_GET['order_id'] ?? null;
if(!$order_id) {
    header("Location: orders.php");
    exit;
}

$order = getOrderById($order_id);
if(!$order || $order['user_id'] != $_SESSION['user_id']){
    header("Location: orders.php");
    exit;
}

// Fetch items
$items = getOrderItems($order_id);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Order Confirmation - DeiGarage</title>
<style>
:root{
    --bg:#1a1a2e; --card:#1f1f3e; --accent:#ff6600;
    --text:#ddd; --text-muted:#bbb; --hover-card:#282844;
    --success:#4caf50; --pending:#ff9800; --cancelled:#f44336;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',Arial,sans-serif;}
body{background:var(--bg);color:var(--text);}
.header{position: sticky;top:0;z-index:1000;display:flex;justify-content:space-between;align-items:center;padding:16px 28px;background:linear-gradient(90deg,#0f1724,#11131a);box-shadow:0 2px 6px rgba(0,0,0,0.4);}
.header .brand{font-weight:700;color:var(--accent);font-size:22px;}
.nav-bar{display:flex;align-items:center;gap:16px;}
.nav-bar a{color:var(--text-muted);text-decoration:none;font-size:14px;transition:0.3s;}
.nav-bar a:hover{color:var(--accent);}
.user-dropdown{position:relative;cursor:pointer;}
.user-dropdown .small{color:var(--text);font-size:14px;}
.user-dropdown .dropdown-content{display:none;position:absolute;right:0;background:var(--card);min-width:160px;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.5);overflow:hidden;z-index:1001;flex-direction:column;}
.user-dropdown .dropdown-content a{display:block;padding:10px 14px;color:var(--text);font-size:14px;}
.user-dropdown .dropdown-content a:hover{background:var(--hover-card);color:var(--accent);}
.user-dropdown:hover .dropdown-content{display:flex;}
.container{padding:28px;max-width:800px;margin:0 auto;}
h2{color:var(--accent);margin-bottom:20px;}
.card{background:var(--card);padding:16px;border-radius:12px;margin-bottom:16px;box-shadow:0 6px 18px rgba(0,0,0,0.6);}
.card:hover{background:var(--hover-card);}
.card strong{color:#fff;}
.card .small{font-size:13px;color:var(--text-muted);}
.card .status{padding:2px 8px;border-radius:6px;font-size:12px;font-weight:600;}
.status-Pending{background:var(--pending);color:#fff;}
.status-Completed{background:var(--success);color:#fff;}
.status-Cancelled{background:var(--cancelled);color:#fff;}
.table{width:100%;border-collapse:collapse;margin-bottom:12px;}
.table th,.table td{padding:12px;border-bottom:1px solid #2b2b4a;color:#ccc;text-align:left;}
.table th{color:#fff;text-align:left;}
.btn{background:var(--accent);color:#fff;padding:8px 12px;border-radius:8px;border:none;cursor:pointer;transition:0.3s;text-decoration:none;}
.btn:hover{background:#ff8533;}
.payment-proof img{max-width:200px;margin-top:8px;border-radius:6px;}
.back-btn{display:inline-block;margin-bottom:16px;padding:6px 12px;background:var(--accent);color:#fff;border-radius:8px;text-decoration:none;font-size:14px;}
.back-btn:hover{background:#ff8533;}
</style>
</head>
<body>

<header class="header">
  <div class="brand">DeiGarage</div>
  <nav class="nav-bar">
    <div class="user-dropdown">
      <span class="small">Hello, <?=esc($_SESSION['fullname'])?> ▾</span>
      <div class="dropdown-content">
        <?php if(isAdmin()): ?><a href="admin_dashboard.php">Dashboard</a><?php endif; ?>
        <a href="index.php">Home</a>
        <a href="profile.php">Profile</a>
        <a href="orders.php">Orders</a>
        <a href="cart.php">Cart</a>
        <a href="login.php" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" method="post" action="logout.php" style="display:none"></form>
      </div>
    </div>
  </nav>
</header>

<div class="container">
  <a href="index.php" class="back-btn">← Continue Shopping</a>
  <h2>Order #<?=esc($order['order_id'])?></h2>
  <div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
      <strong>Status:</strong>
      <span class="status status-<?=esc($order['status'])?>"><?=esc($order['status'])?></span>
    </div>
    <div class="small">Date: <?=esc($order['order_date'])?> • Total: ₱<?=number_format($order['total'],2)?></div>
    <div class="small">Payment: <?=esc($order['payment_method'])?></div>
    <?php if($order['payment_proof']): ?>
      <div class="payment-proof">
        <strong>Payment Proof:</strong><br>
        <img src="<?=esc($order['payment_proof'])?>" alt="Payment Proof">
      </div>
    <?php endif; ?>
  </div>

  <h3>Items:</h3>
  <table class="table">
    <thead>
      <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
      <?php foreach($items as $it): ?>
      <tr>
        <td><?=esc($it['product_name'])?></td>
        <td>₱<?=number_format($it['price'],2)?></td>
        <td><?=esc($it['quantity'])?></td>
        <td>₱<?=number_format($it['price']*$it['quantity'],2)?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>
