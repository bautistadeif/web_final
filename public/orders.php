<?php
// public/orders.php
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) header("Location: login.php");
$orders = getOrdersByUser($_SESSION['user_id']);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Orders - DeiGarage</title>
<style>
:root{
    --bg:#1a1a2e;
    --card:#1f1f3e;
    --accent:#ff6600;
    --text:#ddd;
    --text-muted:#bbb;
    --hover-card:#282844;
    --success:#4caf50;
    --pending:#ff9800;
    --cancelled:#f44336;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',Arial,sans-serif;}
body{background:var(--bg);color:var(--text);}

/* --- Header --- */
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
.header .brand{
    font-weight:700;
    color:var(--accent);
    font-size:22px;
}
.nav-bar{
    display:flex;
    align-items:center;
    gap:16px;
}
.nav-bar a{
    color:var(--text-muted);
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}
.nav-bar a:hover{color:var(--accent);}
.user-dropdown{
    position:relative;
    cursor:pointer;
}
.user-dropdown .small{
    color:var(--text);
    font-size:14px;
}
.user-dropdown .dropdown-content{
    display:none;
    position:absolute;
    right:0;
    background:var(--card);
    min-width:160px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,0.5);
    overflow:hidden;
    z-index:1001;
    flex-direction:column;
}
.user-dropdown .dropdown-content a{
    display:block;
    padding:10px 14px;
    color:var(--text);
    font-size:14px;
}
.user-dropdown .dropdown-content a:hover{
    background:var(--hover-card);
    color:var(--accent);
}
.user-dropdown:hover .dropdown-content{
    display:flex;
}

/* --- Container & Card --- */
.container{
    padding:28px;
    max-width:800px;
    margin:0 auto;
}
h2{color:var(--accent);margin-bottom:20px;}
.card{
    background:var(--card);
    padding:16px;
    border-radius:12px;
    margin-bottom:16px;
    box-shadow:0 6px 18px rgba(0,0,0,0.6);
    transition:0.3s;
}
.card:hover{background:var(--hover-card);}
.card strong{color:#fff;}
.card .small{font-size:13px;color:var(--text-muted);}
.card .status{
    padding:2px 8px;
    border-radius:6px;
    font-size:12px;
    font-weight:600;
}
.status-Pending{background:var(--pending);color:#fff;}
.status-Completed{background:var(--success);color:#fff;}
.status-Cancelled{background:var(--cancelled);color:#fff;}
.card a{color:var(--accent);text-decoration:none;transition:0.3s;}
.card a:hover{color:#ff8533;}

/* --- Back button --- */
.back-btn{
    display:inline-block;
    margin-bottom:16px;
    padding:6px 12px;
    background:var(--accent);
    color:#fff;
    border-radius:8px;
    text-decoration:none;
    font-size:14px;
}
.back-btn:hover{background:#ff8533;}

/* --- Mobile --- */
@media(max-width:600px){
    .container{padding:16px;}
    .card{padding:12px;}
    .header{padding:12px 16px;}
}
</style>
</head>
<body>

<header class="header">
  <div class="brand">DeiGarage</div>
  <nav class="nav-bar">
    <div class="user-dropdown">
      <span class="small">Hello, <?=esc($_SESSION['fullname'])?> ▾</span>
      <div class="dropdown-content">
        <?php if(isAdmin()): ?>
          <a href="admin_dashboard.php">Dashboard</a>
        <?php else: ?>
          <a href="index.php">Home</a>
        <?php endif; ?>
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
  <a href="index.php" class="back-btn">← Back to Home</a>
  <h2>My Orders</h2>
  <?php if(empty($orders)): ?>
    <p class="small">No orders yet. <a href="index.php">Shop now</a></p>
  <?php else: ?>
    <?php foreach($orders as $o): ?>
      <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px">
          <strong>Order #<?=esc($o['order_id'])?></strong>
          <span class="status status-<?=esc($o['status'])?>"><?=esc($o['status'])?></span>
        </div>
        <div class="small">Date: <?=esc($o['order_date'])?> • Total: ₱<?=number_format($o['total'] ?? 0,2)?></div>
        <div style="margin-top:8px">
          <a href="order_view.php?order_id=<?=esc($o['order_id'])?>">View items</a>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

</body>
</html>
