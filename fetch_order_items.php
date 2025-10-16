<?php
require "config.php";

$orderID = $_GET['order_id'] ?? 0;
$stmt = $conn->prepare("SELECT p.ProductName, oi.Quantity, oi.Price 
                        FROM OrderItems oi
                        JOIN Products p ON oi.ProductID = p.ProductID
                        WHERE oi.OrderID = ?");
$stmt->bind_param("i", $orderID);
$stmt->execute();
$res = $stmt->get_result();

$items = [];
while ($row = $res->fetch_assoc()) {
    $items[] = $row;
}
echo json_encode($items);
