<?php
// public/admin_dashboard.php
// Admin dashboard with charts and stats (Chart.js)
// Requirements: includes/db_connect.php that creates $pdo and session with admin role

require_once __DIR__ . '/../includes/db_connect.php';
session_start();

// --- Access control: only allow admin users ---
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

// --- Utility escape function ---
function esc($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* -------------------------
   Summary numbers
   ------------------------- */
// total products
$totalProducts = (int)$pdo->query("SELECT COUNT(*) AS c FROM products")->fetchColumn();

// total orders
$totalOrders = (int)$pdo->query("SELECT COUNT(*) AS c FROM orders")->fetchColumn();

// total revenue
$totalRevenueRow = $pdo->query("SELECT COALESCE(SUM(total),0) AS total_rev FROM orders")->fetch();
$totalRevenue = (float)$totalRevenueRow['total_rev'];

// low stock count (<= 5; adjust threshold if you want)
$lowStockThreshold = 5;
$lowStockStmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE stock <= ?");
$lowStockStmt->execute([$lowStockThreshold]);
$lowStockCount = (int)$lowStockStmt->fetchColumn();


/* -------------------------
   Top selling products
   ------------------------- */
$topProductsStmt = $pdo->query("
    SELECT p.product_id, p.product_name, p.price, COALESCE(SUM(oi.quantity),0) AS units_sold
    FROM products p
    LEFT JOIN order_items oi ON p.product_id = oi.product_id
    GROUP BY p.product_id
    ORDER BY units_sold DESC
    LIMIT 8
");
$topProducts = $topProductsStmt->fetchAll(PDO::FETCH_ASSOC);

/* -------------------------
   Low stock items
   ------------------------- */
$lowStockStmt = $pdo->prepare("SELECT product_id, product_name, stock FROM products WHERE stock <= ? ORDER BY stock ASC LIMIT 10");
$lowStockStmt->execute([$lowStockThreshold]);
$lowStockList = $lowStockStmt->fetchAll(PDO::FETCH_ASSOC);

/* -------------------------
   Sales timeline (last 12 months)
   ------------------------- */
$months = [];
$labels = [];
$revenueData = [];
$ordersCountData = [];
$customersCountData = [];

$now = new DateTime();
$now->modify('first day of this month');
for ($i = 11; $i >= 0; $i--) {
    $d = clone $now;
    $d->modify("-{$i} months");
    $key = $d->format('Y-m');
    $label = $d->format('M Y');
    $months[$key] = ['label' => $label, 'revenue' => 0.0, 'orders' => 0, 'customers' => 0];
    $labels[] = $label;
}

// Fetch revenue & orders
$stmt = $pdo->prepare("
    SELECT DATE_FORMAT(order_date, '%Y-%m') AS ym,
           COALESCE(SUM(total),0) AS revenue,
           COUNT(*) AS orders_count
    FROM orders
    WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY ym
    ORDER BY ym ASC
");
$stmt->execute();
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $ym = $r['ym'];
    if (isset($months[$ym])) {
        $months[$ym]['revenue'] = (float)$r['revenue'];
        $months[$ym]['orders'] = (int)$r['orders_count'];
    }
}

// Fetch new customers
$stmt2 = $pdo->prepare("
    SELECT DATE_FORMAT(date_created, '%Y-%m') AS ym, COUNT(*) AS new_customers
    FROM users
    WHERE date_created >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    GROUP BY ym
    ORDER BY ym ASC
");
$stmt2->execute();
while ($r = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    $ym = $r['ym'];
    if (isset($months[$ym])) {
        $months[$ym]['customers'] = (int)$r['new_customers'];
    }
}

foreach ($months as $m) {
    $revenueData[] = round($m['revenue'], 2);
    $ordersCountData[] = (int)$m['orders'];
    $customersCountData[] = (int)$m['customers'];
}

$labels_json = json_encode(array_values($labels));
$revenue_json = json_encode($revenueData);
$orders_json = json_encode($ordersCountData);
$customers_json = json_encode($customersCountData);

$topProductsNames = json_encode(array_map(function($p){ return $p['product_name']; }, $topProducts));
$topProductsUnits = json_encode(array_map(function($p){ return (int)$p['units_sold']; }, $topProducts));

$totalRevenueDisplay = number_format($totalRevenue, 2);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>DeiGarage Admin Dashboard</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
:root{
  --bg: #0f1724;
  --sidebar: #0d1a2a;
  --card: #1d2130;
  --accent: #ff6600;
  --muted: #a9b0c8;
}
*{box-sizing:border-box}
body{margin:0;background:linear-gradient(180deg,#0b0f1a 0%, #151726 100%);font-family:Poppins,system-ui,Segoe UI,Roboto,Arial;color:#e6eef8}
.layout{display:flex;min-height:100vh}
.sidebar{width:220px;background:var(--sidebar);padding:28px 18px;box-shadow:2px 0 12px rgba(0,0,0,0.5);}
.sidebar h1{margin:0;color:var(--accent);font-size:20px}
.sidebar nav{margin-top:24px}
.sidebar nav a{display:block;color:#dfe7f6;text-decoration:none;padding:10px 8px;margin:6px 0;border-radius:6px;}
.sidebar nav a:hover{background:rgba(255,102,0,0.08);color:var(--accent)}
.main{flex:1;padding:28px}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-bottom:20px}
.card{background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));border-radius:12px;padding:18px;box-shadow:0 10px 30px rgba(2,6,23,0.6);}
.panel{background:var(--card);padding:16px;border-radius:12px;box-shadow:0 8px 20px rgba(0,0,0,0.6)}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:10px;border-bottom:1px solid rgba(255,255,255,0.04);}
@media(max-width:900px){.sidebar{display:none}.cards{grid-template-columns:1fr 1fr}}
</style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <h1>DeiGarage Admin</h1>
    <nav>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="../crud/manage_products.php">Manage Products</a>
      <a href="../crud/manage_orders.php">Manage Orders</a>
      <a href="../public/index.php">View Store</a>
      <a href="../public/logout.php">Logout</a>
    </nav>
  </aside>

  <main class="main">
    <h2 style="color:var(--accent)">Dashboard</h2>

    <div class="cards">
      <div class="card"><h3>Total Products</h3><p><?= $totalProducts ?></p></div>
      <div class="card"><h3>Total Orders</h3><p><?= $totalOrders ?></p></div>
      <div class="card"><h3>Total Revenue</h3><p>₱<?= $totalRevenueDisplay ?></p></div>
      <div class="card"><h3>Low Stock</h3><p><?= $lowStockCount ?></p></div>
    </div>

    <div class="panels">
      <section class="panel">
        <h4>Sales & Orders (12 months)</h4>
        <canvas id="revenueChart"></canvas>
      </section>

      <aside class="panel">
        <h4>Top Selling Products</h4>
        <table class="table">
          <thead><tr><th>Product</th><th>Units Sold</th></tr></thead>
          <tbody>
            <?php foreach ($topProducts as $p): ?>
              <tr><td><?= esc($p['product_name']) ?></td><td><?= (int)$p['units_sold'] ?></td></tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </aside>
    </div>

    <section class="panel" style="margin-top:20px">
      <h4>Orders & Customers Trend</h4>
      <div style="display:flex;gap:18px;flex-wrap:wrap">
        <canvas id="ordersChart" style="flex:1;min-width:300px"></canvas>
        <canvas id="customersChart" style="flex:1;min-width:300px"></canvas>
      </div>
    </section>

    <!-- INSERT HERE: Add more charts or system stats below -->
    <!-- Example: <section class="panel"><h4>Inventory Turnover</h4><canvas id="inventoryChart"></canvas></section> -->

  </main>
</div>

<script>
const labels = <?= $labels_json ?>;
const revenueData = <?= $revenue_json ?>;
const ordersData = <?= $orders_json ?>;
const customersData = <?= $customers_json ?>;

// Example charts (existing)
new Chart(document.getElementById('revenueChart'), {
  type: 'line',
  data: { labels, datasets: [{ label:'Revenue', data:revenueData, borderColor:'#ff6600', fill:true, tension:0.3 }] },
  options:{responsive:true, scales:{x:{ticks:{color:'#cfe2ff'}}, y:{beginAtZero:true,ticks:{color:'#cfe2ff'}}}}
});

new Chart(document.getElementById('ordersChart'), {
  type: 'bar',
  data: { labels, datasets: [{ label:'Orders', data:ordersData, backgroundColor:'rgba(110,193,255,0.2)', borderColor:'#6ec1ff' }] },
  options:{responsive:true, scales:{x:{ticks:{color:'#cfe2ff'}}, y:{beginAtZero:true,ticks:{color:'#cfe2ff'}}}}
});

new Chart(document.getElementById('customersChart'), {
  type: 'line',
  data: { labels, datasets: [{ label:'New Customers', data:customersData, borderColor:'#9b59b6', fill:true }] },
  options:{responsive:true, scales:{x:{ticks:{color:'#cfe2ff'}}, y:{beginAtZero:true,ticks:{color:'#cfe2ff'}}}}
});
</script>
</body>
</html>
