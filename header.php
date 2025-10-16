<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connect DB
$conn = new mysqli("localhost", "root", "", "demand_system");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Count items in cart
$cartCount = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += $item['quantity'];
    }
}

// Fetch latest order status for logged-in user
$orderStatus = null;
if (isset($_SESSION['user_id'])) {
    $userID = $_SESSION['user_id'];
    $result = $conn->query("
        SELECT Status 
        FROM orders 
        WHERE UserID = $userID 
        ORDER BY OrderDate DESC 
        LIMIT 1
    ");
    if ($result && $result->num_rows > 0) {
        $orderStatus = $result->fetch_assoc()['Status'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FoodApp</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background-color: #fff;
      color: #333;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 50px;
      background-color: white;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .brand-text {
      font-size: 1.5rem;
      font-weight: bold;
      color: #d90429;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    nav a {
      margin: 0 10px;
      text-decoration: none;
      font-weight: 500;
      color: #333;
    }
    .order-btn {
      background-color: #d90429;
      color: white;
      padding: 8px 15px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
    }
    .cart-count {
      background: #d90429;
      color: white;
      font-size: 0.8rem;
      padding: 2px 7px;
      border-radius: 50%;
      margin-left: 5px;
    }
    .status-badge {
      font-size: 0.9rem;
      font-weight: bold;
      padding: 5px 10px;
      border-radius: 20px;
      margin-left: 15px;
    }
    .status-pending { background: orange; color: white; }
    .status-completed { background: green; color: white; }
    .status-none { background: gray; color: white; }
  </style>
</head>
<body>
<header>
  <div class="brand-text">
    <img src="images/jollibee-logo.png" alt="Logo" height="40">
    FoodApp
  </div>
  <nav>
    <a href="menu.php">Menu</a>
    <a href="stores.php">Stores</a>
    <a href="order.php" class="order-btn">Order Now</a>
    <a href="cart.php" class="order-btn">🛒 My Cart (<?= $cartCount ?>)</a>
    <?php if ($cartCount > 0): ?>
      <span class="cart-count"><?= $cartCount ?></span>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id'])): ?>
      <span id="order-status" class="status-badge 
        <?= $orderStatus === 'Pending' ? 'status-pending' : 
           ($orderStatus === 'Completed' ? 'status-completed' : 'status-none') ?>">
        <?= $orderStatus === 'Pending' ? 'Order Pending ⏳' : 
           ($orderStatus === 'Completed' ? 'Ready to Claim 🎉' : 'No Active Orders') ?>
      </span>
    <?php endif; ?>
  </nav>
</header>

<div class="container mt-4">

<!-- Auto-refresh order status -->
<script>
setInterval(() => {
    fetch("order_status_api.php")
        .then(res => res.json())
        .then(data => {
            let badge = document.getElementById("order-status");
            if (badge) {
                badge.innerHTML = data.message;
                badge.className = "status-badge " + data.class;
            }
        });
}, 5000);
</script>
