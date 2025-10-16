<?php
session_start();
$conn = new mysqli("localhost", "root", "", "demand_system");

// ✅ Restrict access to admin only
if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    $validActions = ['accept', 'decline', 'complete'];
    if (in_array($action, $validActions)) {
        $statusMap = [
            'accept' => 'Accepted',
            'decline' => 'Declined',
            'complete' => 'Completed'
        ];
        $newStatus = $statusMap[$action];

        $stmt = $conn->prepare("UPDATE orders SET Status = ? WHERE OrderID = ?");
        $stmt->bind_param("si", $newStatus, $id);
        $stmt->execute();

        $_SESSION['message'] = "✅ Order #$id has been marked as $newStatus!";
        header("Location: admin_orders.php");
        exit();
    }
}

// ✅ Filters
$filter = $_GET['filter'] ?? 'all';
$search = $_GET['search'] ?? '';

$sql = "SELECT o.OrderID, o.UserID, o.Status, o.OrderDate, o.TotalAmount, 
        u.Username, u.FullName 
        FROM orders o
        JOIN users u ON o.UserID = u.UserID
        WHERE 1=1";

if ($filter !== 'all') {
    $sql .= " AND o.Status = '" . $conn->real_escape_string($filter) . "'";
}
if (!empty($search)) {
    $safe = $conn->real_escape_string($search);
    $sql .= " AND (u.FullName LIKE '%$safe%' OR o.OrderID LIKE '%$safe%')";
}
$sql .= " ORDER BY o.OrderDate DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Orders</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* === Global Styling === */
body {
  font-family: 'Poppins', sans-serif;
  background: #f9fafb;
  margin: 0;
  opacity: 0;
  transform: translateY(20px);
  animation: fadeInUp 0.8s ease forwards;
}

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

/* === Header === */
header {
  background: #c8102e;
  color: white;
  padding: 20px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

header h1 {
  margin: 0;
  font-size: 26px;
  letter-spacing: 0.5px;
}

.logout-btn, .back-btn {
  background: white;
  color: #c8102e;
  border: none;
  padding: 10px 18px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

.logout-btn:hover, .back-btn:hover {
  background: #ffe6e6;
  transform: scale(1.05);
}

/* === Container === */
.container {
  width: 90%;
  margin: 40px auto;
  background: white;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  padding: 25px;
  animation: slideUp 0.7s ease forwards;
}

@keyframes slideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

/* === Filter Bar === */
.filter-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  flex-wrap: wrap;
  gap: 10px;
}

.filter-bar form {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

select, input[type="text"] {
  padding: 10px 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
}

button {
  padding: 9px 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

.search-btn {
  background: #c8102e;
  color: white;
}

.search-btn:hover {
  background: #a50f26;
  transform: translateY(-2px);
}

/* === Table === */
table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
  border-radius: 10px;
  overflow: hidden;
}

th {
  background: #c8102e;
  color: white;
  padding: 12px;
  font-size: 15px;
}

td {
  padding: 10px;
  border-bottom: 1px solid #eee;
  transition: background 0.3s;
}

tr {
  opacity: 0;
  transform: translateY(10px);
  animation: fadeRow 0.5s ease forwards;
}

@keyframes fadeRow {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* === Buttons === */
.btn {
  border: none;
  padding: 8px 14px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  margin: 2px;
  transition: all 0.3s ease;
}

.accept-btn { background: #28a745; color: white; }
.accept-btn:hover { background: #23913c; transform: translateY(-2px); }

.complete-btn { background: #007bff; color: white; }
.complete-btn:hover { background: #0069d9; transform: translateY(-2px); }

.decline-btn { background: #dc3545; color: white; }
.decline-btn:hover { background: #c82333; transform: translateY(-2px); }

/* === Status (text only, no background) === */
.status {
  font-weight: 600;
  font-size: 15px;
}

.Pending { color: #ff9800; }
.Accepted { color: #28a745; }
.Completed { color: #007bff; }
.Declined { color: #dc3545; }
</style>
</head>

<body>

<header>
  <h1>Manage Orders</h1>
  <div>
    <button class="back-btn" onclick="window.location.href='admin.php'">Back</button>
    <button class="logout-btn" onclick="window.location.href='logout.php'">Logout</button>
  </div>
</header>

<div class="container">
  <div class="filter-bar">
    <form method="GET" action="">
      <select name="filter">
        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All</option>
        <option value="Pending" <?= $filter === 'Pending' ? 'selected' : '' ?>>Pending</option>
        <option value="Accepted" <?= $filter === 'Accepted' ? 'selected' : '' ?>>Accepted</option>
        <option value="Completed" <?= $filter === 'Completed' ? 'selected' : '' ?>>Completed</option>
        <option value="Declined" <?= $filter === 'Declined' ? 'selected' : '' ?>>Declined</option>
      </select>
      <input type="text" name="search" placeholder="Search name or order ID" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="search-btn">Search</button>
    </form>
  </div>

  <table>
    <tr>
      <th>Order ID</th>
      <th>Full Name</th>
      <th>Total Amount</th>
      <th>Order Date</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
    <?php if ($result->num_rows > 0): 
      $rowDelay = 0;
      while($row = $result->fetch_assoc()): 
        $rowDelay += 0.1; // delay for staggered animation
    ?>
        <tr style="animation-delay: <?= $rowDelay ?>s;">
          <td><?= $row['OrderID'] ?></td>
          <td><?= htmlspecialchars($row['FullName']) ?></td>
          <td>₱<?= number_format($row['TotalAmount'], 2) ?></td>
          <td><?= $row['OrderDate'] ?></td>
          <td><span class="status <?= $row['Status'] ?>"><?= $row['Status'] ?></span></td>
          <td>
            <?php if ($row['Status'] === 'Pending'): ?>
              <button class="btn accept-btn" onclick="confirmAction('accept', <?= $row['OrderID'] ?>)">Accept</button>
              <button class="btn decline-btn" onclick="confirmAction('decline', <?= $row['OrderID'] ?>)">Decline</button>
            <?php elseif ($row['Status'] === 'Accepted'): ?>
              <button class="btn complete-btn" onclick="confirmAction('complete', <?= $row['OrderID'] ?>)">Complete</button>
            <?php else: ?>
              -
            <?php endif; ?>
          </td>
        </tr>
    <?php endwhile; else: ?>
      <tr><td colspan="6">No orders found.</td></tr>
    <?php endif; ?>
  </table>
</div>

<script>
function confirmAction(action, id) {
  const actionText = {
    'accept': 'Accept this order?',
    'decline': 'Decline this order?',
    'complete': 'Mark this order as completed?'
  };
  const color = {
    'accept': '#28a745',
    'decline': '#dc3545',
    'complete': '#007bff'
  };
  Swal.fire({
    title: "Confirm Action",
    text: actionText[action],
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: color[action],
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, proceed"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = `admin_orders.php?action=${action}&id=${id}`;
    }
  });
}

<?php if (!empty($_SESSION['message'])): ?>
Swal.fire({
  icon: 'success',
  title: '<?= $_SESSION['message'] ?>',
  timer: 2500,
  showConfirmButton: false
});
<?php unset($_SESSION['message']); endif; ?>
</script>

</body>
</html>
