<?php
session_start();
$conn = new mysqli("localhost", "root", "", "demand_system");
header('Content-Type: application/json');

// Require login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    echo json_encode(['success' => false, 'message' => 'Please log in first.']);
    exit;
}

// Require cart
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Your cart is empty.']);
    exit;
}

$userID = $_SESSION['user_id'];
$total = 0;

// Compute total
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Insert order
$stmt = $conn->prepare("INSERT INTO orders (UserID, TotalAmount, Status, OrderDate) VALUES (?, ?, 'Pending', NOW())");
$stmt->bind_param("id", $userID, $total);
$stmt->execute();
$orderID = $conn->insert_id;

// Bulk insert for order details
$values = [];
foreach ($_SESSION['cart'] as $item) {
    $itemID = (int)$item['id'];
    $qty = (int)$item['quantity'];
    $price = (float)$item['price'];
    $values[] = "($orderID, $itemID, $qty, $price)";
}

if (!empty($values)) {
    $conn->query("INSERT INTO orderdetails (OrderID, ItemID, Quantity, Price) VALUES " . implode(',', $values));
}

// Clear cart
unset($_SESSION['cart']);

// Send JSON response
echo json_encode([
    'success' => true,
    'message' => 'Order placed successfully!',
    'order_id' => $orderID
]);
?>
