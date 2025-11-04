<?php
// public/add_product.php
require_once __DIR__ . '/../includes/functions.php';
if (!isAdmin()) { header("Location: login.php"); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['product_name'] ?? '');
    $brand = trim($_POST['brand'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $compat = trim($_POST['compatibility'] ?? '');
    $desc = trim($_POST['description'] ?? '');

    if ($name === '' || $price <= 0) $errors[] = "Name and price required.";
    if (empty($errors)) {
        addProduct($name, $brand, $category, $price, $stock, $compat, $desc);
        header("Location: dashboard.php?added=1");
        exit;
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Add Product</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<h2>Add Product</h2>
<?php foreach($errors as $e): ?><p style="color:red"><?=esc($e)?></p><?php endforeach;?>
<form method="post">
    <label>Name: <input name="product_name" required></label><br>
    <label>Brand: <input name="brand"></label><br>
    <label>Category: <input name="category"></label><br>
    <label>Price: <input name="price" type="number" step="0.01" required></label><br>
    <label>Stock: <input name="stock" type="number" value="0"></label><br>
    <label>Compatibility: <input name="compatibility"></label><br>
    <label>Description: <textarea name="description"></textarea></label><br>
    <button type="submit">Add</button>
</form>
</body></html>
