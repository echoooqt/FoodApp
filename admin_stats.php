<?php
session_start();
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    http_response_code(403);
    echo json_encode(["error" => "Unauthorized"]);
    exit();
}

header('Content-Type: application/json');
$conn = new mysqli("localhost", "root", "", "demand_system");

if ($conn->connect_error) {
    echo json_encode(["error" => "DB Connection Failed"]);
    exit();
}

$data = [
    "totalUsers"       => $conn->query("SELECT COUNT(*) AS c FROM users")->fetch_assoc()['c'],
    "totalAdmins"      => $conn->query("SELECT COUNT(*) AS c FROM users WHERE Role = 'admin'")->fetch_assoc()['c'],
    "totalOrders"      => $conn->query("SELECT COUNT(*) AS c FROM orders")->fetch_assoc()['c'],
    "pendingOrders"    => $conn->query("SELECT COUNT(*) AS c FROM orders WHERE Status = 'Pending'")->fetch_assoc()['c'],
    "completedOrders"  => $conn->query("SELECT COUNT(*) AS c FROM orders WHERE Status = 'Completed'")->fetch_assoc()['c']
];

echo json_encode($data);
