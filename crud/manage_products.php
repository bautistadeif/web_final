<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $data = [
        'product_name' => trim($_POST['product_name'] ?? ''),
        'brand' => trim($_POST['brand'] ?? ''),
        'category' => trim($_POST['category'] ?? ''),
        'price' => (float)($_POST['price'] ?? 0),
        'stock' => (int)($_POST['stock'] ?? 0),
        'compatibility' => trim($_POST['compatibility'] ?? ''),
        'description' => trim($_POST['description'] ?? '')
    ];

    if ($data['product_name'] === '' || $data['price'] <= 0) $err = "Name and price required.";
    else {
        if ($action === 'create') insertProduct($data);
        if ($action === 'edit') updateProduct((int)$_POST['product_id'], $data);
        header("Location: manage_products.php");
        exit;
    }
}

if (isset($_GET['delete'])) {
    deleteProductById((int)$_GET['delete']);
    header("Location: manage_products.php?deleted=1");
    exit;
}

$products = fetchProducts(500);
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Products - Admin</title>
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
  font-family: "Poppins", sans-serif;
  background: var(--bg);
  color: var(--text);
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
.btn {
  background:var(--accent); color:#fff; border:none;
  padding:8px 14px; border-radius:8px; cursor:pointer;
  transition:background 0.3s;
}
.btn:hover { background:#e45d00; }
.search-box input {
  background:#1e293b; color:#fff; border:1px solid #374151;
  border-radius:8px; padding:8px 12px; width:250px;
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
.table tr:hover { background:#1e2535; }
.table th { color:var(--accent); font-weight:600; }
.actions a {
  color:var(--accent); text-decoration:none; margin-right:8px;
}
.actions a.delete { color:#ff5555; }
.modal {
  position:fixed; top:0; left:0; width:100%; height:100%;
  background:rgba(0,0,0,0.6); display:none; justify-content:center; align-items:center;
  z-index:999;
}
.modal-content {
  background:var(--card); padding:20px; border-radius:10px; width:400px;
}
.modal-content h3 { margin-top:0; color:var(--accent); }
.input {
  width:100%; padding:8px; border:1px solid #374151;
  background:#0f1724; color:#fff; border-radius:6px; margin:8px 0;
}
.modal-buttons {
  display:flex; justify-content:flex-end; gap:10px; margin-top:10px;
}
</style>
</head>
<body>
<div class="container">
  <aside class="sidebar">
    <div>
      <h2 style="color:var(--accent)">Admin</h2>
      <a href="../public/admin_dashboard.php">Dashboard</a>
      <a href="manage_products.php">Manage Products</a>
      <a href="manage_orders.php">Manage Orders</a>
    </div>
    <a href="../public/index.php" style="margin-top:20px">← Back to Store</a>
  </aside>

  <main class="main">
    <div class="topbar">
      <div class="search-box">
        <input type="text" id="search" placeholder="Search product...">
      </div>
      <button class="btn" id="addBtn">+ Add Product</button>
    </div>

    <div class="card">
      <table class="table" id="productTable">
        <thead>
          <tr>
            <th>#</th><th>Name</th><th>Brand</th><th>Price</th><th>Stock</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($products as $p): ?>
          <tr>
            <td><?=esc($p['product_id'])?></td>
            <td><?=esc($p['product_name'])?></td>
            <td><?=esc($p['brand'])?></td>
            <td>₱<?=number_format($p['price'],2)?></td>
            <td><?=esc($p['stock'])?></td>
            <td class="actions">
              <a href="#" class="edit" data-id="<?=esc($p['product_id'])?>" 
                data-name="<?=esc($p['product_name'])?>"
                data-brand="<?=esc($p['brand'])?>"
                data-category="<?=esc($p['category'])?>"
                data-price="<?=esc($p['price'])?>"
                data-stock="<?=esc($p['stock'])?>"
                data-compatibility="<?=esc($p['compatibility'])?>"
                data-description="<?=esc($p['description'])?>">Edit</a>
              <a href="?delete=<?=esc($p['product_id'])?>" class="delete" onclick="return confirm('Delete product?')">Delete</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Modal -->
<div class="modal" id="productModal">
  <div class="modal-content">
    <h3 id="modalTitle">Add Product</h3>
    <form method="post" id="productForm">
      <input type="hidden" name="action" id="action" value="create">
      <input type="hidden" name="product_id" id="product_id">
      <input class="input" name="product_name" id="product_name" placeholder="Product Name" required>
      <input class="input" name="brand" id="brand" placeholder="Brand">
      <input class="input" name="category" id="category" placeholder="Category">
      <input class="input" name="price" id="price" placeholder="Price" type="number" step="0.01">
      <input class="input" name="stock" id="stock" placeholder="Stock" type="number" min="0">
      <input class="input" name="compatibility" id="compatibility" placeholder="Compatibility">
      <textarea class="input" name="description" id="description" placeholder="Description"></textarea>
      <div class="modal-buttons">
        <button type="button" class="btn" id="cancelBtn">Cancel</button>
        <button type="submit" class="btn">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
const modal = document.getElementById('productModal');
const addBtn = document.getElementById('addBtn');
const cancelBtn = document.getElementById('cancelBtn');
const form = document.getElementById('productForm');

addBtn.onclick = () => {
  modal.style.display = 'flex';
  document.getElementById('modalTitle').innerText = 'Add Product';
  form.reset();
  document.getElementById('action').value = 'create';
};

cancelBtn.onclick = () => modal.style.display = 'none';

document.querySelectorAll('.edit').forEach(btn => {
  btn.onclick = () => {
    modal.style.display = 'flex';
    document.getElementById('modalTitle').innerText = 'Edit Product';
    document.getElementById('action').value = 'edit';
    document.getElementById('product_id').value = btn.dataset.id;
    document.getElementById('product_name').value = btn.dataset.name;
    document.getElementById('brand').value = btn.dataset.brand;
    document.getElementById('category').value = btn.dataset.category;
    document.getElementById('price').value = btn.dataset.price;
    document.getElementById('stock').value = btn.dataset.stock;
    document.getElementById('compatibility').value = btn.dataset.compatibility;
    document.getElementById('description').value = btn.dataset.description;
  };
});

window.onclick = e => { if (e.target === modal) modal.style.display = 'none'; };

// Search Filter
document.getElementById('search').addEventListener('keyup', function() {
  const value = this.value.toLowerCase();
  document.querySelectorAll('#productTable tbody tr').forEach(row => {
    row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
  });
});
</script>
</body>
</html>
