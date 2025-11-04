<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

$user_id = $_SESSION['user_id'] ?? null;
$fullname = $_SESSION['fullname'] ?? 'Guest';
$cartItems = getCartItems($user_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? 'Cash on Delivery';
    if ($user_id && !empty($cartItems)) {
        createOrder($user_id, $payment_method, $cartItems);
        header("Location: index.php");
        exit;
    }
}

$cartEmpty = empty($cartItems);
$total = 0;
if (!$cartEmpty) {
    foreach ($cartItems as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - DeiGarage</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        /* Navbar */
        .navbar {
            background-color: #007BFF;
            color: #fff;
            padding: 12px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            margin-left: 15px;
            font-weight: bold;
        }
        .navbar a:hover {
            text-decoration: underline;
        }
        .container {
            width: 90%;
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
        }
        th {
            background: #007BFF;
            color: #fff;
        }
        tbody tr:nth-child(even) {
            background: #f9f9f9;
        }
        tfoot td {
            font-weight: bold;
            background: #f1f1f1;
        }
        .empty {
            color: #777;
            font-size: 18px;
        }
        .checkout-btn {
            padding: 12px 25px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }
        .checkout-btn:hover {
            background-color: #0056b3;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        select {
            padding: 8px;
            width: 100%;
            max-width: 250px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div>Hello, <?= esc($fullname); ?></div>
        <div>
            <a href="index.php">Home</a>
            <a href="my_history.php">My History</a>
            <a href="cart.php">Cart (<?= count($cartItems); ?>)</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h1>Checkout</h1>

        <?php if ($cartEmpty): ?>
            <p class="empty">Your cart is empty.</p>
        <?php else: ?>
            <form method="POST">
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td><?= esc($item['product_name']); ?></td>
                                <td>₱<?= number_format($item['price'], 2); ?></td>
                                <td><?= $item['quantity']; ?></td>
                                <td>₱<?= number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total</td>
                            <td>₱<?= number_format($total, 2); ?></td>
                        </tr>
                    </tfoot>
                </table>

                <label for="payment_method">Payment Method:</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                    <option value="GCash">GCash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>

                <button type="submit" class="checkout-btn">Place Order</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
