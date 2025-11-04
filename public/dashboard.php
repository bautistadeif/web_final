<?php
require_once __DIR__ . '/../includes/db_connect.php';
session_start();

// Check admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

// Fetch summary data
$totalSales = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn() ?? 0;
$totalCustomers = $pdo->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 5")->fetchColumn();

// Top-selling products
$topProducts = $pdo->query("
    SELECT p.name, SUM(oi.quantity) as total_sold
    FROM order_items oi
    JOIN products p ON p.product_id = oi.product_id
    GROUP BY p.product_id
    ORDER BY total_sold DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Chart data (sales per day)
$salesData = $pdo->query("
    SELECT DATE(order_date) as day, SUM(total_amount) as total
    FROM orders
    GROUP BY DATE(order_date)
    ORDER BY day ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - DeiGarage</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460);
  color: #fff;
}
.dashboard {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
  gap: 20px;
  padding: 30px;
}
.card {
  background: rgba(20,20,40,0.8);
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.6);
  transition: 0.3s;
}
.card:hover {
  transform: translateY(-5px);
}
.card h3 { color: #ff6600; margin: 0 0 10px 0; }
.card p { font-size: 1.4em; margin: 0; }

.chart-container {
  background: rgba(25,25,45,0.9);
  margin: 30px;
  padding: 20px;
  border-radius: 12px;
}
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
table th, table td {
  padding: 10px;
  border-bottom: 1px solid #333;
  text-align: left;
}
table th { color: #ff6600; }
</style>
</head>
<body>
<h1 style="text-align:center; padding:20px; color:#ff6600;">Admin Dashboard</h1>

<div class="dashboard">
  <div class="card">
    <h3>Total Sales</h3>
    <p><?= $totalSales ?></p>
  </div>
  <div class="card">
    <h3>Total Revenue</h3>
    <p>₱<?= number_format($totalRevenue, 2) ?></p>
  </div>
  <div class="card">
    <h3>Total Customers</h3>
    <p><?= $totalCustomers ?></p>
  </div>
  <div class="card">
    <h3>Low Stock Items</h3>
    <p><?= $lowStock ?></p>
  </div>
</div>

<div class="chart-container">
  <h2>Sales Overview</h2>
  <canvas id="salesChart"></canvas>
</div>

<div class="chart-container">
  <h2>Top Selling Items</h2>
  <table>
    <tr><th>Product</th><th>Units Sold</th></tr>
    <?php foreach ($topProducts as $prod): ?>
      <tr>
        <td><?= htmlspecialchars($prod['name']) ?></td>
        <td><?= $prod['total_sold'] ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<script>
const ctx = document.getElementById('salesChart');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($salesData, 'day')) ?>,
    datasets: [{
      label: 'Sales (₱)',
      data: <?= json_encode(array_column($salesData, 'total')) ?>,
      borderColor: '#ff6600',
      backgroundColor: 'rgba(255,102,0,0.2)',
      fill: true,
      tension: 0.3
    }]
  },
  options: {
    scales: {
      x: { grid: { color: '#333' }},
      y: { grid: { color: '#333' }, beginAtZero: true }
    },
    plugins: { legend: { labels: { color: '#fff' } } }
  }
});
</script>
</body>
</html>
