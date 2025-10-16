<?php
session_start();
$conn = new mysqli("localhost", "root", "", "demand_system");

// ✅ Require login and restrict only 'user' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// ✅ Redirect if cart empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>⚠️ Your cart is empty. <a href='menu.php'>Go back to menu</a></p>";
    exit();
}

// ✅ Handle order confirmation
if (isset($_POST['confirm_order'])) {
    $conn->begin_transaction(); // ⚡ start transaction

    try {
        $userID = $_SESSION['user_id'];
        $total = 0;

        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // ✅ Insert order header
        $stmt = $conn->prepare("INSERT INTO orders (UserID, TotalAmount, Status, OrderDate) VALUES (?, ?, 'Pending', NOW())");
        $stmt->bind_param("id", $userID, $total);
        $stmt->execute();
        $orderID = $conn->insert_id;

        // ✅ Build bulk insert query for details
        $values = [];
        foreach ($_SESSION['cart'] as $item) {
            $itemID = (int)$item['id'];
            $qty = (int)$item['quantity'];
            $price = (float)$item['price'];
            $values[] = "($orderID, $itemID, $qty, $price)";
        }

        if (!empty($values)) {
            $sql = "INSERT INTO orderdetails (OrderID, ItemID, Quantity, Price) VALUES " . implode(',', $values);
            $conn->query($sql);
        }

        // ✅ Commit and clear
        $conn->commit();
        unset($_SESSION['cart']);
        header("Location: order_success.php?order_id=" . $orderID);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        echo "<p style='color:red;'>❌ Error: " . $e->getMessage() . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout - FoodApp</title>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #f7f7f7;
    color: #333;
  }
  .container {
    max-width: 850px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 5px 18px rgba(0,0,0,0.1);
  }
  h2 {
    color: #d90429;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    margin-bottom: 25px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    text-align: center;
    padding: 14px;
    border-bottom: 1px solid #eee;
  }
  th {
    background: #f9f9f9;
    font-weight: 600;
    color: #444;
  }
  td {
    font-size: 15px;
  }
  .total {
    text-align: right;
    font-size: 1.3rem;
    font-weight: bold;
    margin-top: 20px;
  }
  .btn {
    display: inline-block;
    background: #d90429;
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: 0.3s ease;
    margin-top: 25px;
  }
  .btn:hover {
    background: #b90321;
    transform: scale(1.03);
  }
  .btn-secondary {
    background: #555;
  }
  .btn-secondary:hover {
    background: #333;
  }
  .action-row {
    text-align: center;
    margin-top: 30px;
  }
  .highlight {
    color: #d90429;
  }
</style>
</head>
<body>
<div class="container">
  <h2>🧾 Confirm Your Order</h2>

  <table>
    <tr>
      <th>Item</th>
      <th>Price</th>
      <th>Qty</th>
      <th>Subtotal</th>
    </tr>
    <?php 
    $total = 0;
    foreach ($_SESSION['cart'] as $item):
      $subtotal = $item['price'] * $item['quantity'];
      $total += $subtotal;
    ?>
    <tr>
      <td><?= htmlspecialchars($item['name']) ?></td>
      <td>₱<?= number_format($item['price'], 2) ?></td>
      <td><?= $item['quantity'] ?></td>
      <td>₱<?= number_format($subtotal, 2) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <div class="total">
    Total: <span class="highlight">₱<?= number_format($total, 2) ?></span>
  </div>

  <div class="action-row">
    <form method="POST" style="display:inline;">
      <button type="submit" name="confirm_order" class="btn" id="orderBtn">Place Order</button>
    </form>
    <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
    <a href="menu.php" class="btn btn-secondary">Menu</a>
  </div>
</div>

<script>
  const btn = document.getElementById('orderBtn');
  btn?.addEventListener('click', () => {
    btn.disabled = true;
    btn.textContent = "Processing...";
    btn.style.opacity = "0.7";
  });
</script>
</body>
</html>
