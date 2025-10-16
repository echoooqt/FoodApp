<?php
session_start();
$conn = new mysqli("localhost", "root", "", "demand_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id'])) {
    header("Location: menu.php");
    exit;
}

$orderID = intval($_GET['id']);

$stmt = $conn->prepare("SELECT o.*, u.FullName FROM orders o JOIN users u ON o.UserID = u.UserID WHERE o.OrderID = ?");
$stmt->bind_param("i", $orderID);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    echo "<h2>Order not found.</h2>";
    exit;
}

$stmt = $conn->prepare("SELECT od.Quantity, m.ItemName, m.Price 
                        FROM orderdetails od 
                        JOIN menu m ON od.ItemID = m.ItemID 
                        WHERE od.OrderID = ?");
$stmt->bind_param("i", $orderID);
$stmt->execute();
$orderItems = $stmt->get_result();

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Success | Food App</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f8fafc;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }

    .card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        padding: 30px 25px;
        max-width: 380px;
        width: 100%;
        text-align: center;
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ✅ Centered checkmark */
    .checkmark {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 6px solid #28a745;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 25px;
        position: relative;
    }

    .checkmark::after {
        content: "";
        width: 26px;
        height: 50px;
        border-right: 6px solid #28a745;
        border-bottom: 6px solid #28a745;
        transform: scale(0) rotate(45deg);
        animation: draw 0.4s ease-out 0.3s forwards;
    }

    @keyframes draw {
        to { transform: scale(1) rotate(45deg); }
    }

    h1 {
        color: #28a745;
        margin: 10px 0;
        font-size: 1.6rem;
        font-weight: 600;
    }

    p {
        color: #444;
        margin: 4px 0;
        font-size: 0.95rem;
    }

    .summary {
        text-align: left;
        border-top: 1px solid #ddd;
        padding-top: 10px;
        margin-top: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px;
    }

    td {
        padding: 5px 0;
        font-size: 0.9rem;
    }

    td:last-child {
        text-align: right;
    }

    .total {
        border-top: 1px dashed #aaa;
        margin-top: 8px;
        padding-top: 8px;
        font-weight: bold;
        text-align: right;
    }

    .btns {
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .btn {
        background: #d90429;
        color: white;
        text-decoration: none;
        padding: 9px 18px;
        border-radius: 8px;
        font-weight: 500;
        font-size: 0.9rem;
        border: none;
        cursor: pointer;
        transition: 0.3s;
    }

    .btn:hover {
        background: #b00322;
    }

    .footer {
        text-align: center;
        margin-top: 15px;
        color: #777;
        font-size: 0.8rem;
        border-top: 1px dashed #ddd;
        padding-top: 10px;
    }

    .footer p {
        margin: 3px 0;
    }

    /* ✅ Compact print layout */
    @media print {
        body {
            background: white;
            margin: 0;
            padding: 0;
        }

        .card {
            box-shadow: none;
            border-radius: 0;
            padding: 10px;
            width: 80mm;
            margin: 0 auto;
        }

        h1 {
            font-size: 1rem;
            margin: 5px 0;
        }

        p, td {
            font-size: 0.8rem;
        }

        table td {
            padding: 2px 0;
        }

        .total {
            border-top: 1px dashed #000;
            font-size: 0.85rem;
        }

        .btns, .checkmark {
            display: none;
        }

        @page {
            size: 80mm auto;
            margin: 4mm;
        }
    }
</style>
</head>
<body>

<div class="card">
    <div class="checkmark"></div>
    <h1>Order Successful!</h1>
    <p>Thank you, <strong><?= htmlspecialchars($order['FullName']) ?></strong></p>
    <p>Order ID: <strong>#<?= $order['OrderID'] ?></strong></p>

    <div class="summary">
        <table>
            <?php while ($item = $orderItems->fetch_assoc()):
                $subtotal = $item['Price'] * $item['Quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['ItemName']) ?> x<?= $item['Quantity'] ?></td>
                <td>₱<?= number_format($subtotal, 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <div class="total">Total: ₱<?= number_format($total, 2) ?></div>
        <p><small><?= date('F j, Y, g:i a', strtotime($order['OrderDate'])) ?></small></p>
    </div>

    <div class="btns">
        <button onclick="window.print()" class="btn">Print</button>
        <a href="menu.php" class="btn">Back to Menu</a>
    </div>

    <div class="footer">
        <p><strong>Food App</strong> — Delicious food, delivered fresh 🍴</p>
        <p> Urgello St. Sambag 1, Cebu City </p>
        <p>09602070972 </p>
    </div>
</div>

</body>
</html>
