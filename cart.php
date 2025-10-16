<?php
session_start();

// ✅ Initialize cart session
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ Handle AJAX actions (update, remove, clear)
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'update') {
        $index = (int)$_POST['index'];
        $qty = (int)$_POST['quantity'];
        if ($qty <= 0) {
            unset($_SESSION['cart'][$index]);
        } else {
            $_SESSION['cart'][$index]['quantity'] = $qty;
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        echo json_encode(['status' => 'success']);
        exit();
    }

    if ($_POST['action'] === 'remove') {
        $index = (int)$_POST['index'];
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
        echo json_encode(['status' => 'success']);
        exit();
    }

    if ($_POST['action'] === 'clear') {
        $_SESSION['cart'] = [];
        echo json_encode(['status' => 'success']);
        exit();
    }
}

// ✅ Handle checkout
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['user_id'])) {
        // Save intended page for redirect after login
        $_SESSION['redirect_after_login'] = "order_success.php";
        header("Location: login.php");
        exit();
    } else {
        // Go directly to order success page
        header("Location: order_success.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Cart - FoodApp</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
  body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: #fafafa;
    color: #333;
  }
  .container {
    max-width: 900px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  }
  h2 {
    font-weight: 600;
    color: #d90429;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
  }
  th, td {
    border-bottom: 1px solid #eee;
    padding: 12px;
    text-align: center;
  }
  th {
    background: #f7f7f7;
  }
  input[type="number"] {
    width: 70px;
    padding: 5px;
    text-align: center;
  }
  .btn {
    background: #d90429;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    margin: 8px 5px;
    transition: background 0.2s ease;
  }
  .btn:hover {
    background: #b90321;
  }
  .btn-clear {
    background: #555;
  }
  .btn-clear:hover {
    background: #333;
  }
  .remove-btn {
    color: #d90429;
    background: none;
    border: none;
    font-weight: 600;
    cursor: pointer;
  }
  .remove-btn:hover {
    text-decoration: underline;
  }
  .total {
    font-size: 1.2rem;
    font-weight: bold;
    text-align: right;
    margin-top: 20px;
    transition: opacity 0.3s ease;
  }
  .fade {
    opacity: 0.3;
  }
</style>
</head>
<body>
<div class="container">
  <h2>🛒 My Cart</h2>

  <?php if (empty($_SESSION['cart'])): ?>
    <p>Your cart is empty.</p>
    <a href="menu.php" class="btn">Browse Menu</a>
  <?php else: ?>
    <table id="cartTable">
      <tr>
        <th>Item</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
      </tr>
      <?php $total = 0; foreach ($_SESSION['cart'] as $index => $item):
        $subtotal = $item['price'] * $item['quantity'];
        $total += $subtotal;
      ?>
      <tr data-index="<?= $index ?>">
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td class="price" data-price="<?= $item['price'] ?>">₱<?= number_format($item['price'], 2) ?></td>
        <td><input type="number" class="qty" value="<?= $item['quantity'] ?>" min="0"></td>
        <td class="subtotal">₱<?= number_format($subtotal, 2) ?></td>
        <td><button class="remove-btn">❌ Remove</button></td>
      </tr>
      <?php endforeach; ?>
    </table>

    <div class="total" id="totalDisplay">Total: ₱<?= number_format($total, 2) ?></div>

    <button id="clearCart" class="btn btn-clear">Clear Cart</button>
    <form method="POST" action="cart.php" style="display:inline;">
      <button type="submit" name="checkout" class="btn">Proceed to Checkout</button>
    </form>
  <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const table = document.querySelector('#cartTable');
  const totalDisplay = document.querySelector('#totalDisplay');
  const clearCartBtn = document.querySelector('#clearCart');

  // Smooth fade animation for totals
  function animateTotal() {
    totalDisplay.classList.add('fade');
    setTimeout(() => totalDisplay.classList.remove('fade'), 300);
  }

  // Recalculate totals instantly
  function updateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal').forEach(sub => {
      total += parseFloat(sub.textContent.replace(/[₱,]/g, '')) || 0;
    });
    totalDisplay.textContent = "Total: ₱" + total.toFixed(2);
    animateTotal();
  }

  // --- Quantity change event ---
  table?.addEventListener('input', e => {
    if (e.target.classList.contains('qty')) {
      const row = e.target.closest('tr');
      const index = row.dataset.index;
      const price = parseFloat(row.querySelector('.price').dataset.price);
      const qty = parseInt(e.target.value) || 0;
      const subtotalCell = row.querySelector('.subtotal');
      subtotalCell.textContent = "₱" + (price * qty).toFixed(2);
      updateTotal();

      fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'update', index: index, quantity: qty })
      });
    }
  });

  // --- Remove item ---
  table?.addEventListener('click', e => {
    if (e.target.classList.contains('remove-btn')) {
      const row = e.target.closest('tr');
      const index = row.dataset.index;
      row.remove();
      updateTotal();

      fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'remove', index: index })
      }).then(() => {
        if (document.querySelectorAll('#cartTable tr[data-index]').length === 0) {
          location.reload(); // If empty, reload to show empty cart message
        }
      });
    }
  });

  // --- Clear cart ---
  clearCartBtn?.addEventListener('click', () => {
    if (confirm("Are you sure you want to clear your cart?")) {
      fetch('cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ action: 'clear' })
      }).then(() => location.reload());
    }
  });
});
</script>
</body>
</html>
