<?php
require_once __DIR__ . '/../includes/functions.php';

$search = '';
$products = fetchProducts(200); // Fetch all products

// Handle search
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $products = array_filter($products, function($p) use ($search){
        return stripos($p['product_name'], $search) !== false;
    });
}

// Handle Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    $product_id = (int)$_POST['product_id'];
    $quantity   = max(1, (int)$_POST['quantity']);
    $product = getProduct($product_id);

    if (!$product || $quantity > $product['stock']) {
        header("Location: cart.php?error=stock_shortage&product_id={$product_id}");
        exit;
    }

    $user_id = $_SESSION['user_id'];
    addToCart($user_id, $product_id, $quantity);

    header('Location: cart.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>DeiGarage - Home</title>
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
.container {padding:28px;}
h2 {color:var(--accent);margin-bottom:18px;}
.search-bar {margin-bottom:20px;display:flex;gap:6px;max-width:300px;}
.search-bar input[type=text] {flex:1;padding:6px 10px;border-radius:20px;border:1px solid #2b2b4a;background:#11131a;color:#ddd;}
.search-bar button {padding:6px 12px;border:none;border-radius:20px;background:var(--accent);color:#fff;cursor:pointer;}
.products {display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:20px;}
.card {background:var(--card);padding:16px;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.6);}
.card h3 {margin:8px 0 6px;color:#fff;font-size:18px;}
.card p {margin:4px 0;color:var(--text-muted);font-size:14px;}
.card .price {color:var(--accent);font-weight:600;font-size:16px;margin:6px 0;}
.card .btn {background:var(--accent); color:#fff; border:none; padding:8px 12px; border-radius:8px; cursor:pointer;}
.card .btn:hover {background:#ff8533;}
.card input[type=number] {width:60px;padding:6px;border-radius:6px;border:1px solid #2b2b4a;background:#0f1724;color:#ddd;margin-right:6px;}
@media(max-width:768px) {.nav-bar {flex-direction:column;gap:8px;} .header {padding:12px 16px;}}
</style>
</head>
<body>
<header class="header">
    <div class="brand">DeiGarage</div>
    <nav class="nav-bar">
        <?php if(isLoggedIn()): ?>
            <span class="small">Hello, <?=esc($_SESSION['fullname'])?></span>
            <a href="index.php">Home</a>
            <a href="my_history.php">My History</a>
            <a href="cart.php">Cart</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="cart.php">Cart</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">
<h2>Products</h2>
<form method="get" class="search-bar">
    <input type="text" name="search" placeholder="Search products..." value="<?=esc($search)?>">
    <button type="submit">Search</button>
</form>

<div class="products">
<?php foreach($products as $p):
    $current = getProduct($p['product_id']); // always get latest stock
    $stock_text = $current['stock'] > 0 ? "Stock: {$current['stock']}" : "<span style='color:#ff4d4d;font-weight:600;'>Out of Stock</span>";
?>
<div class="card">
<h3><?=esc($current['product_name'])?></h3>
<p class="small">Brand: <?=esc($current['brand'])?> • Category: <?=esc($current['category'])?></p>
<p class="price">₱<?=number_format($current['price'],2)?></p>
<p class="small">Compat: <?=esc($current['compatibility'])?></p>
<p class="small"><?= $stock_text ?></p>

<?php if($current['stock'] > 0 && isLoggedIn()): ?>
<form method="post" style="display:flex;align-items:center;">
    <input type="hidden" name="product_id" value="<?=esc($current['product_id'])?>">
    <input type="number" name="quantity" value="1" min="1" max="<?=esc($current['stock'])?>">
    <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
</form>
<?php endif; ?>
</div>
<?php endforeach; ?>
</div>
</div>
</body>
</html>
