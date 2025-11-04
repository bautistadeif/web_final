<?php
// includes/functions.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db_connect.php';

/* ---------- Auth helpers ---------- */
function loginUser($userRow) {
    // store minimal user info
    $_SESSION['user_id'] = $userRow['user_id'];
    $_SESSION['fullname'] = $userRow['fullname'];
    $_SESSION['email'] = $userRow['email'];
    $_SESSION['role'] = $userRow['role'];
}

function logout() {
    session_unset();
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

/* ---------- Users ---------- */
function getUserByEmail($email) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createUser($fullname, $email, $password, $role='customer') {
    global $pdo;
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$fullname, $email, $hash, $role]);
}

function updateUser($user_id, $fullname, $email) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET fullname = ?, email = ? WHERE user_id = ?");
    return $stmt->execute([$fullname, $email, $user_id]);
}

/* ---------- Products ---------- */
function fetchProducts($limit=200) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY date_added DESC LIMIT ?");
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProduct($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function insertProduct($data) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO products (product_name, brand, category, price, stock, compatibility, description, date_added) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
    return $stmt->execute([
        $data['product_name'],
        $data['brand'],
        $data['category'],
        $data['price'],
        $data['stock'],
        $data['compatibility'],
        $data['description']
    ]);
}

function updateProduct($id, $data) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE products SET product_name=?, brand=?, category=?, price=?, stock=?, compatibility=?, description=? WHERE product_id=?");
    return $stmt->execute([
        $data['product_name'],
        $data['brand'],
        $data['category'],
        $data['price'],
        $data['stock'],
        $data['compatibility'],
        $data['description'],
        $id
    ]);
}

function deleteProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = ?");
    return $stmt->execute([$id]);
}

/* ---------- Cart ---------- */
function addToCart($user_id, $product_id, $qty = 1) {
    global $pdo;
    if ($user_id) {
        // check existing
        $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
        $row = $stmt->fetch();
        if ($row) {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE cart_id = ?");
            return $stmt->execute([$qty, $row['cart_id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            return $stmt->execute([$user_id, $product_id, $qty]);
        }
    } else {
        // guest session cart
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        if (!isset($_SESSION['cart'][$product_id])) $_SESSION['cart'][$product_id] = 0;
        $_SESSION['cart'][$product_id] += $qty;
        return true;
    }
}

function getCartItems($user_id = null) {
    global $pdo;
    $items = [];
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT c.cart_id, c.product_id, c.quantity, p.product_name, p.price FROM cart c JOIN products p ON c.product_id = p.product_id WHERE c.user_id = ?");
        $stmt->execute([$user_id]);
        $items = $stmt->fetchAll();
    } else {
        if (!empty($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $pid => $qty) {
                $p = getProduct($pid);
                if ($p) {
                    $items[] = ['product_id'=>$p['product_id'],'product_name'=>$p['product_name'],'price'=>$p['price'],'quantity'=>$qty];
                }
            }
        }
    }
    return $items;
}

function removeCartItem($cart_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE cart_id = ?");
    return $stmt->execute([$cart_id]);
}

function clearUserCart($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    return $stmt->execute([$user_id]);
}

/* ---------- Orders ---------- */
function createOrder($user_id, $payment_method, $items) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        $total = 0;
        foreach ($items as $it) $total += $it['price'] * $it['quantity'];
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, payment_method, status, order_date) VALUES (?, ?, ?, 'Pending', NOW())");
        $stmt->execute([$user_id, $total, $payment_method]);
        $order_id = $pdo->lastInsertId();
        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmtUpdateStock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE product_id = ?");
        foreach ($items as $it) {
            $stmtItem->execute([$order_id, $it['product_id'], $it['quantity'], $it['price']]);
            $stmtUpdateStock->execute([$it['quantity'], $it['product_id']]);
        }
        // remove cart entries
        clearUserCart($user_id);
        $pdo->commit();
        return $order_id;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function getOrdersByUser($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getOrderItems($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT oi.*, p.product_name FROM order_items oi JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = ?");
    $stmt->execute([$order_id]);
    return $stmt->fetchAll();
}

/* ---------- Admin helpers ---------- */
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: ../public/login.php");
        exit;
    }
}

function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
