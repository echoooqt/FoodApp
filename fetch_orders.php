<?php
require "config.php";

$result = $conn->query("
    SELECT o.OrderID, u.Username, o.TotalAmount, o.Status, o.CreatedAt
    FROM Orders o
    JOIN Users u ON o.UserID = u.UserID
    ORDER BY o.CreatedAt DESC
");

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = [
        "OrderID" => $row["OrderID"],
        "Username" => $row["Username"],
        "TotalAmount" => number_format($row["TotalAmount"], 2),
        "Status" => $row["Status"],
        "CreatedAt" => date("M d, Y H:i", strtotime($row["CreatedAt"]))
    ];
}

echo json_encode($orders);
?>
