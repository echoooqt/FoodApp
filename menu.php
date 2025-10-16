<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "demand_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get user full name
$fullname = "";
if (isset($_SESSION['user_id'])) {
    $userID = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT FullName FROM users WHERE UserID = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $fullname = $res ? $res['FullName'] : "";
}

// Initialize cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
$cartCount = array_sum(array_column($_SESSION['cart'], 'quantity'));

// Checkout process
if (isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    $userID = $_SESSION['user_id'];
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders (UserID, TotalAmount, Status, OrderDate) VALUES (?, ?, 'Pending', NOW())");
    $stmt->bind_param("id", $userID, $total);
    $stmt->execute();
    $orderID = $stmt->insert_id;

    // Insert order details
    $stmt_detail = $conn->prepare("INSERT INTO orderdetails (OrderID, ItemID, Quantity) VALUES (?, ?, ?)");
    foreach ($_SESSION['cart'] as $item) {
        $stmt_detail->bind_param("iii", $orderID, $item['id'], $item['quantity']);
        $stmt_detail->execute();
    }

    // Clear cart and show success
    $_SESSION['cart'] = [];
    $_SESSION['order_success'] = [
        'order_id' => $orderID,
        'total' => $total
    ];
    header("Location: menu.php?success=1");
    exit();
}

$result = $conn->query("SELECT * FROM Menu");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Menu | FoodApp</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(120deg, #fff5f6, #ffe3e7);
        color: #333;
        min-height: 100vh;
        opacity: 0;
        transition: opacity 0.8s ease-in-out;
    }
    body.loaded { opacity: 1; }

    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 50px;
        background-color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .brand-text {
        font-size: 1.6rem;
        font-weight: 700;
        color: #d90429;
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
    }

    nav a {
        position: relative;
        margin: 0 14px;
        text-decoration: none;
        font-weight: 500;
        color: #333;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    nav a:hover { color: #d90429; }

    nav a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 0%;
        height: 3px;
        background-color: #d90429;
        border-radius: 2px;
        transition: width 0.35s ease;
    }
    nav a:hover::after { width: 100%; }

    .order-btn {
        background-color: #d90429;
        color: #fff !important;
        padding: 8px 20px;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 0.3s ease, transform 0.3s ease;
        cursor: pointer;
        border: none;
    }
    .order-btn:hover {
        background-color: #b00322;
        transform: scale(1.05);
    }

    .cart-count {
        background: white;
        color: #d90429;
        font-size: 0.8rem;
        padding: 2px 7px;
        border-radius: 50%;
        border: 2px solid #d90429;
        margin-left: 5px;
    }

    .section {
        max-width: 1200px;
        margin: 50px auto;
        padding: 0 20px;
        animation: slideIn 0.7s ease;
    }

    @keyframes slideIn {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .section h2 {
        font-size: 1.8rem;
        color: #d90429;
        font-weight: 700;
        margin-bottom: 25px;
        text-align: center;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 25px;
    }

    .card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        overflow: hidden;
        transition: transform 0.25s ease;
    }
    .card:hover { transform: scale(1.03); }

    .card img {
        width: 100%;
        height: 170px;
        object-fit: cover;
    }

    .card-content { padding: 15px; }

    .card h3 {
        font-size: 1.1rem;
        color: #333;
        margin-bottom: 8px;
    }

    .price {
        font-weight: bold;
        color: #d90429;
        margin-bottom: 10px;
    }

    .add-btn {
        background: #d90429;
        color: white;
        border: none;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        float: right;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .add-btn:hover {
        background: #b10321;
        transform: scale(1.05);
    }

    #cartSidebar {
        position: fixed;
        right: -400px;
        top: 0;
        width: 350px;
        height: 100%;
        background: white;
        box-shadow: -4px 0 10px rgba(0,0,0,0.1);
        padding: 20px;
        transition: right 0.4s ease;
        z-index: 999;
        overflow-y: auto;
    }
    #cartSidebar h3 { color:#d90429; margin-bottom:15px; }
    #cartItems li {
        margin-bottom: 10px;
        border-bottom: 1px solid #eee;
        padding-bottom: 5px;
    }
    .remove-btn {
        background: none;
        border: none;
        color: #d90429;
        font-weight: bold;
        cursor: pointer;
    }
</style>
</head>
<body>
<header>
    <div class="brand-text" onclick="window.location.href='index.php'">
        <img src="images/logo.png" alt="Logo" height="60">
        FoodApp
    </div>

    <nav>
        <a href="index.php">Home</a>
        <button type="button" class="order-btn" onclick="toggleCart(true)">
            Your Cart <span class="cart-count"><?= $cartCount ?></span>
        </button>
        <form method="POST" style="display:inline;">
            <button type="submit" name="checkout" class="order-btn">Checkout</button>
        </form>
    </nav>
</header>

<section class="section">
    <h2>Our Menu</h2>
    <div class="menu-grid">
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
          <img src="images/<?= htmlspecialchars($row['MenuImage']) ?>" alt="<?= htmlspecialchars($row['ItemName']) ?>">
          <div class="card-content">
            <h3><?= htmlspecialchars($row['ItemName']) ?></h3>
            <p class="price">₱<?= number_format($row['Price'], 2) ?></p>
            <form method="POST">
              <input type="hidden" name="id" value="<?= $row['ItemID'] ?>">
              <input type="hidden" name="name" value="<?= htmlspecialchars($row['ItemName']) ?>">
              <input type="hidden" name="price" value="<?= $row['Price'] ?>">
              <button type="submit" name="add_to_cart" class="add-btn">Add</button>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
</section>

<div id="cartSidebar">
  <h3>Your Cart</h3>
  <ul id="cartItems" style="list-style:none; padding:0;"></ul>
  <p id="cartTotal" style="font-weight:600; margin-top:10px;">Total: ₱0.00</p>
  <button onclick="toggleCart(false)" style="
    margin-top:15px; background:#d90429; color:white;
    border:none; padding:8px 16px; border-radius:6px; cursor:pointer;">
    Close
  </button>
</div>

<?php if (isset($_SESSION['order_success'])): 
$order = $_SESSION['order_success']; ?>
<script>
Swal.fire({
  icon: 'success',
  title: 'Order Successful!',
  html: `
    <p style="font-size:1.1rem;">Your order has been placed successfully.</p>
    <p style="margin-top:8px;"><strong>Order ID:</strong> <?= $order['order_id'] ?></p>
    <p><strong>Total:</strong> ₱<?= number_format($order['total'], 2) ?></p>
  `,
  confirmButtonText: 'View Order Details',
  confirmButtonColor: '#d90429'
}).then(() => {
  window.location.href = 'order_success.php?id=<?= $order['order_id'] ?>';
});
</script>
<?php unset($_SESSION['order_success']); endif; ?>

<script>
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("loaded");

  document.querySelectorAll('.add-btn').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      const form = btn.closest('form');
      const formData = new FormData(form);

      fetch('add_to_cart.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          document.querySelector('.cart-count').textContent = data.cartCount;
        }
      });
    });
  });
});

function toggleCart(open = false) {
  const sidebar = document.getElementById('cartSidebar');
  sidebar.style.right = open ? '0' : '-400px';

  if (open) {
    fetch('get_cart.php')
      .then(res => res.json())
      .then(data => {
        if (data.success) updateCartDisplay(data.cartItems);
      });
  }
}

function updateCartDisplay(items) {
  const list = document.getElementById('cartItems');
  const total = document.getElementById('cartTotal');
  list.innerHTML = '';
  let sum = 0;

  items.forEach(item => {
    const li = document.createElement('li');
    li.innerHTML = `
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <span>${item.name} (x${item.quantity})</span>
        <div>
          <strong>₱${(item.price * item.quantity).toFixed(2)}</strong>
          <button class="remove-btn" onclick="removeItem(${item.id})">✕</button>
        </div>
      </div>
    `;
    list.appendChild(li);
    sum += item.price * item.quantity;
  });
  total.textContent = 'Total: ₱' + sum.toFixed(2);
}

function removeItem(id) {
  fetch('remove_from_cart.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + id
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      document.querySelector('.cart-count').textContent = data.cartCount;
      updateCartDisplay(data.cartItems);
    }
  });
}
</script>
</body>
</html>
