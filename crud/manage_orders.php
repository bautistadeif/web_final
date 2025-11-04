<?php
require_once __DIR__ . '/../includes/db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

// $pdo = connectDB();

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $oid = (int)$_POST['order_id'];
    $status = $_POST['status'] ?? 'Pending';
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->execute([$status, $oid]);
    header("Location: manage_orders.php");
    exit;
}

// Fetch all orders
$stmt = $pdo->query("SELECT o.*, u.fullname FROM orders o JOIN users u ON o.user_id = u.user_id ORDER BY order_date DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Manage Orders - Admin</title>
<style>
:root {
  --bg:#111827;
  --card:#1f2937;
  --accent:#ff6600;
  --text:#e5e7eb;
  --muted:#9ca3af;
}
body {
  margin:0;
  font-family:"Poppins",sans-serif;
  background:var(--bg);
  color:var(--text);
}
.container { display:flex; min-height:100vh; }
.sidebar {
  width:230px; background:#0f172a; padding:20px;
  display:flex; flex-direction:column; justify-content:space-between;
}
.sidebar a {
  color:#ddd; text-decoration:none; display:block;
  padding:8px 0; font-size:15px;
}
.sidebar a:hover { color:var(--accent); }
.main { flex:1; padding:20px; }
.topbar {
  display:flex; justify-content:space-between; align-items:center;
  margin-bottom:20px;
}
.search-box input {
  background:#1e293b; color:#fff; border:1px solid #374151;
  border-radius:8px; padding:8px 12px; width:260px;
}
.card {
  background:var(--card); padding:20px; border-radius:12px;
  box-shadow:0 0 10px rgba(0,0,0,0.3);
}
.table {
  width:100%; border-collapse:collapse; margin-top:15px;
}
.table th, .table td {
  padding:12px; border-bottom:1px solid #374151;
  text-align:left; font-size:14px;
}
.table tr:hover { background:#1e2535; transition:0.2s; }
.table th { color:var(--accent); font-weight:600; }
select {
  background:#0f1724; color:#fff; border:1px solid #374151;
  border-radius:6px; padding:6px 10px;
}
.btn {
  background:var(--accent); color:#fff; border:none;
  padding:6px 10px; border-radius:8px; cursor:pointer;
}
.btn:hover { background:#e45d00; }
.actions a {
  color:var(--accent); text-decoration:none; margin-left:8px;
}
.actions a:hover { text-decoration:underline; }
</style>
</head>
<body>
<div class="container">
  <aside class="sidebar">
    <div>
      <h2 style="color:var(--accent)">Admin</h2>
      <a href="../public/admin_dashboard.php">Dashboard</a>
      <a href="manage_products.php">Manage Products</a>
      <a href="manage_orders.php" style="color:var(--accent)">Manage Orders</a>
    </div>
    <a href="../public/index.php" style="margin-top:20px">← Back to Store</a>
  </aside>

  <main class="main">
    <div class="topbar">
      <h2 style="color:var(--accent); margin:0;">Orders Manager</h2>
      <div class="search-box">
        <input type="text" id="search" placeholder="Search order or customer...">
      </div>
    </div>

    <div class="card">
      <table class="table" id="orderTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Payment</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td>#<?=esc($o['order_id'])?></td>
            <td><?=esc($o['fullname'])?></td>
            <td>₱<?=number_format($o['total'] ?? 0,2)?></td>
            <td>
              <form method="post" style="display:inline;">
                <input type="hidden" name="order_id" value="<?=esc($o['order_id'])?>">
                <select name="status">
                  <?php foreach(['Pending','Processing','Shipped','Delivered','Cancelled'] as $s): ?>
                    <option value="<?=$s?>" <?=($s==$o['status'])?'selected':''?>><?=$s?></option>
                  <?php endforeach;?>
                </select>
                <button class="btn" type="submit">Update</button>
              </form>
            </td>
            <td><?=esc($o['payment_method'] ?? 'N/A')?></td>
            <td><?=date("M d, Y", strtotime($o['order_date']))?></td>
            <td class="actions">
              <a href="../public/order_view.php?order_id=<?=esc($o['order_id'])?>">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<script>
// Live search filter
document.getElementById('search').addEventListener('keyup', function() {
  const value = this.value.toLowerCase();
  document.querySelectorAll('#orderTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
  });
});
</script>
</body>
</html>
