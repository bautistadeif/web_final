<?php
// public/profile.php
require_once __DIR__ . '/../includes/functions.php';
if (!isLoggedIn()) header("Location: login.php");
$user = getUserById($_SESSION['user_id']);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($fullname === '' || $email === '') $errors[] = "All fields required.";
    else {
        updateUser($_SESSION['user_id'], $fullname, $email);
        $_SESSION['fullname'] = $fullname;
        $_SESSION['email'] = $email;
        header("Location: profile.php?updated=1"); exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Profile - DeiGarage</title>
<style>
:root{
    --bg:#1a1a2e;
    --card:#1f1f3e;
    --accent:#ff6600;
    --text:#ddd;
    --text-muted:#bbb;
    --hover-card:#282844;
}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Poppins',Arial,sans-serif;}
body{background:var(--bg);color:var(--text);}

/* --- Header --- */
.header{
    position: sticky;
    top:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:16px 28px;
    background:linear-gradient(90deg,#0f1724,#11131a);
    box-shadow:0 2px 6px rgba(0,0,0,0.4);
}
.header .brand{
    font-weight:700;
    color:var(--accent);
    font-size:22px;
}
.nav-bar{
    display:flex;
    align-items:center;
    gap:16px;
}
.nav-bar a{
    color:var(--text-muted);
    text-decoration:none;
    font-size:14px;
    transition:0.3s;
}
.nav-bar a:hover{color:var(--accent);}
.user-dropdown{
    position:relative;
    cursor:pointer;
}
.user-dropdown .small{
    color:var(--text);
    font-size:14px;
}
.user-dropdown .dropdown-content{
    display:none;
    position:absolute;
    right:0;
    background:var(--card);
    min-width:160px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,0.5);
    overflow:hidden;
    z-index:1001;
    flex-direction:column;
}
.user-dropdown .dropdown-content a{
    display:block;
    padding:10px 14px;
    color:var(--text);
    font-size:14px;
}
.user-dropdown .dropdown-content a:hover{
    background:var(--hover-card);
    color:var(--accent);
}
.user-dropdown:hover .dropdown-content{
    display:flex;
}

/* --- Container & Card --- */
.container{
    padding:28px;
    display:flex;
    justify-content:center;
}
.card{
    background:var(--card);
    padding:20px;
    border-radius:12px;
    width:100%;
    max-width:480px;
    box-shadow:0 6px 18px rgba(0,0,0,0.6);
    transition:0.3s;
}
.card:hover{background:var(--hover-card);}
h2{color:var(--accent);margin-bottom:20px;}
.input{
    width:100%;
    padding:10px;
    margin:8px 0 16px 0;
    border-radius:6px;
    border:1px solid #2b2b4a;
    background:#0f1724;
    color:#ddd;
}
.btn{
    background:var(--accent);
    color:#fff;
    padding:10px 14px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    transition:0.3s;
}
.btn:hover{background:#ff8533;}
.error{
    background:#330000;
    color:#ffd6d6;
    padding:8px 12px;
    border-radius:6px;
    margin-bottom:12px;
    font-size:14px;
}

/* --- Mobile --- */
@media(max-width:600px){
    .container{padding:16px;}
    .card{padding:16px;}
}
</style>
</head>
<body>

<header class="header">
  <div class="brand">DeiGarage</div>
  <nav class="nav-bar">
    <div class="user-dropdown">
      <span class="small">Hello, <?=esc($_SESSION['fullname'])?> ▾</span>
      <div class="dropdown-content">
        <?php if(isAdmin()): ?>
          <a href="admin_dashboard.php">Dashboard</a>
        <?php else: ?>
          <a href="index.php">Home</a>
        <?php endif; ?>
        <a href="profile.php">Profile</a>
        <a href="orders.php">Orders</a>
        <a href="cart.php">Cart</a>
        <a href="login.php" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" method="post" action="logout.php" style="display:none"></form>
      </div>
    </div>
  </nav>
</header>

<div class="container">
  <div class="card">
    <h2>Profile</h2>
    <?php if(!empty($errors)): ?>
      <div class="error"><?=esc(implode('<br>',$errors))?></div>
    <?php elseif(isset($_GET['updated'])): ?>
      <div style="background:#003300;color:#b6ffb6;padding:8px 12px;border-radius:6px;margin-bottom:12px;font-size:14px;">Profile updated successfully.</div>
    <?php endif; ?>
    <form method="post">
      <label>Full name</label>
      <input class="input" name="fullname" value="<?=esc($user['fullname'])?>">
      <label>Email</label>
      <input class="input" name="email" value="<?=esc($user['email'])?>">
      <button class="btn" type="submit">Update</button>
    </form>
  </div>
</div>

</body>
</html>
