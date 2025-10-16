<?php
session_start();

// Redirect if cart is empty
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    header("Location: menu.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "demand_system");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data from checkout form
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$subtotal = $_POST['subtotal'];
$deliveryFee = $_POST['deliveryFee'];
$total = $_POST['total'];

// Insert into orders table
$stmt = $conn->prepare("INSERT INTO orders (CustomerName, Phone, Address, Subtotal, DeliveryFee, Total, OrderDate) 
                        VALUES (?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("sssddd", $fullname, $phone, $address, $subtotal, $deliveryFee, $total);
$stmt->execute();
$orderID = $stmt->insert_id;
$stmt->close();

// Insert each cart item into orderdetails
foreach ($_SESSION['cart'] as $item) {
    $stmt = $conn->prepare("INSERT INTO orderdetails (OrderID, ItemID, Quantity, Price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiid", $orderID, $item['id'], $item['quantity'], $item['price']);
    $stmt->execute();
    $stmt->close();
}

// Clear cart
unset($_SESSION['cart']);

// Redirect to success page
header("Location: order_success.php?orderID=" . $orderID);
exit();
?>
