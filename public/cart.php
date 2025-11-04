<?php
require_once __DIR__ . '/../includes/functions.php';
$user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
$error_msg = '';
$total = 0;
$stock_issue = false;

// Fetch cart items
$items = getCartItems($user_id);

// --- Handle POST actions ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Remove item
    if (isset($_POST['remove_cart_id'])) {
        $cid = (int)$_POST['remove_cart_id'];
        removeCartItem($cid);
        header('Location: cart.php');
        exit;
    }

    // Update quantities
    if (isset($_POST['update_qty'])) {
        foreach ($_POST['qty'] as $pid => $qty) {
            $qty = max(1, (int)$qty);
            $product = getProduct($pid);

            if ($product) {
                if ($qty > $product['stock']) {
                    $error_msg = 'Sorry, "' . esc($product['product_name']) . '" does not have enough stock. Quantity adjusted.';
                    $qty = $product['stock'];
                    $stock_issue = true;
                }

                if ($user_id) {
                    $stmt = $pdo->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?");
                    $stmt->execute([$qty, $user_id, $pid]);
                } else {
                    $_SESSION['cart'][$pid] = $qty;
                }
            }
        }
        header('Location: cart.php');
        exit;
    }
}

// --- Refresh items with latest stock ---
foreach ($items as $k => $it) {
    $product = getProduct($it['product_id']);
    $items[$k]['stock'] = $product['stock'] ?? 0;

    // Auto-adjust quantity if exceeds stock
    if ($it['quantity'] > $items[$k]['stock']) {
        $qty = $items[$k]['stock'];
        if ($qty > 0) {
            if ($user_id) {
                $stmt = $pdo->prepare("UPDATE cart SET quantity=? WHERE user_id=? AND product_id=?");
                $stmt->execute([$qty, $user_id, $it['product_id']]);
            } else {
                $_SESSION['cart'][$it['product_id']] = $qty;
            }
            $items[$k]['quantity'] = $qty;
            $stock_issue = true;
        } else {
            // Remove item if stock is 0
            if ($user_id) {
                $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id=? AND product_id=?");
                $stmt->execute([$user_id, $it['product_id']]);
            } else {
                unset($_SESSION['cart'][$it['product_id']]);
            }
            unset($items[$k]);
            $stock_issue = true;
        }
    }

    $total += $items[$k]['price'] * $items[$k]['quantity'];
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Cart - DeiGarage</title>
<style>
:root{--bg:#1a1a2e;--card:#1f1f3e;--accent:#ff6600;--text:#ddd;--text-muted:#bbb;--hover-card:#282844;--error:#ff4d4d;}
body{background:var(--bg);color:var(--text);font-family:'Poppins',Arial,sans-serif;margin:0;}
.header{position:sticky;top:0;display:flex;justify-content:space-between;align-items:center;padding:16px 28px;background:linear-gradient(90deg,#0f1724,#11131a);}
.header .brand{color:var(--accent);font-weight:700;font-size:22px;}
.nav-bar a{color:var(--text);margin-left:12px;text-decoration:none;}
.nav-bar a:hover{color:var(--accent);}
.container{padding:28px;max-width:900px;margin:0 auto;}
h2{color:var(--accent);margin-bottom:20px;}
.table{width:100%;border-collapse:collapse;margin-bottom:12px;}
.table th,.table td{padding:12px;border-bottom:1px solid #2b2b4a;color:#ccc;}
.table th{color:#fff;}
input[type=number]{padding:6px 8px;width:60px;border-radius:6px;border:1px solid #2b2b4a;background:#0f1724;color:#ddd;}
.btn{background:var(--accent);color:#fff;padding:6px 12px;border:none;border-radius:8px;cursor:pointer;}
.btn:hover{background:#ff8533;}
.alert-error{background:var(--error);color:#fff;padding:10px 14px;border-radius:6px;margin-bottom:16px;font-size:14px;}
.total{font-weight:700;font-size:18px;margin-top:12px;color:#fff;}
</style>
</head>
<body>
<header class="header">
<div class="brand">DeiGarage</div>
<nav class="nav-bar">
<?php if(isLoggedIn()): ?>
<span>Hello, <?=esc($_SESSION['fullname'])?></span>
<a href="index.php">Home</a>
<a href="logout.php">Logout</a>
<?php else: ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php endif; ?>
</nav>
</header>

<div class="container">
<h2>Your Cart</h2>

<?php if($error_msg): ?>
<div class="alert-error"><?= $error_msg ?></div>
<?php endif; ?>

<?php if(empty($items)): ?>
<p>Your cart is empty. <a href="index.php" style="color:var(--accent)">Shop now</a></p>
<?php else: ?>
<form method="post">
<table class="table">
<thead>
<tr><th>Product</th><th>Price</th><th>Qty</th><th>Stock</th><th>Subtotal</th><th>Action</th></tr>
</thead>
<tbody>
<?php foreach($items as $it): ?>
<tr>
<td><?=esc($it['product_name'])?></td>
<td>₱<?=number_format($it['price'],2)?></td>
<td><input type="number" name="qty[<?=esc($it['product_id'])?>]" value="<?=esc($it['quantity'])?>" min="1" max="<?=esc($it['stock'])?>"></td>
<td><?= $it['stock'] ?></td>
<td>₱<?=number_format($it['price'] * $it['quantity'],2)?></td>
<td><button type="submit" name="remove_cart_id" value="<?=esc($it['cart_id'])?>" class="btn">Remove</button></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<button type="submit" name="update_qty" class="btn">Update Quantities</button>
</form>

<p class="total">Total: ₱<?=number_format($total,2)?></p>

<?php if(isLoggedIn()): ?>
<form method="post" action="checkout.php">
<?php if($stock_issue): ?>
<p style="color:#ff4d4d;">Some quantities were adjusted due to stock limits. Please review before checkout.</p>
<button type="submit" class="btn" disabled>Checkout</button>
<?php else: ?>
<label>Payment:
<select name="payment_method" required>
<option value="">--Select--</option>
<option>Cash on Delivery</option>
<option>GCash</option>
<option>Bank Transfer</option>
</select>
</label>
<button type="submit" class="btn">Checkout</button>
<?php endif; ?>
</form>
<?php else: ?>
<p>Please <a href="login.php" style="color:var(--accent)">login</a> to checkout.</p>
<?php endif; ?>
<a href="index.php" class="btn" style="margin-top:12px;display:inline-block;">Add More Items</a>
<?php endif; ?>
</div>
</body>
</html>
