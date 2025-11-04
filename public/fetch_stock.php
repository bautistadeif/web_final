<?php
// public/fetch_stock.php
require_once __DIR__ . '/../includes/functions.php';

$products = fetchProducts(200);
$stockData = [];
foreach($products as $p){
    $stockData[$p['product_id']] = (int)$p['stock'];
}

header('Content-Type: application/json');
echo json_encode($stockData);
exit;
