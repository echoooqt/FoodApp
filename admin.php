<?php
session_start();

if (!isset($_SESSION['user_id']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
/* === GLOBAL === */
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

/* === HEADER === */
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

.btn-group {
  display: flex;
  align-items: center;
  gap: 10px;
}

.btn-header {
  background: white;
  color: #c8102e;
  border: none;
  padding: 10px 18px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn-header:hover {
  background: #ffe6e6;
  transform: scale(1.05);
}

/* === CONTAINER === */
.container {
  width: 90%;
  margin: 40px auto;
  background: white;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
  padding: 30px;
  text-align: center;
  animation: slideUp 0.7s ease forwards;
}

@keyframes slideUp {
  from { transform: translateY(20px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

h2 {
  color: #333;
  margin-bottom: 30px;
  font-weight: 600;
}

/* === STATS CARDS === */
.stats-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
  margin-bottom: 50px;
}

.stat-card {
  background: #fff;
  border-radius: 15px;
  width: 200px;
  padding: 25px 10px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  transition: 0.3s;
  text-align: center;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.stat-title {
  font-weight: 600;
  color: #666;
}

.stat-value {
  font-size: 1.8rem;
  color: #c8102e;
  font-weight: bold;
}

/* === DASHBOARD CARDS === */
.card-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
}

.card {
  background: white;
  border-radius: 15px;
  width: 250px;
  padding: 30px 20px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  transition: 0.3s;
  text-align: center;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.card h3 {
  margin-top: 15px;
  color: #c8102e;
  font-size: 1.1rem;
}

.btn {
  display: inline-block;
  margin-top: 15px;
  background: #c8102e;
  color: white;
  padding: 10px 18px;
  border-radius: 10px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn:hover {
  background: #a50f26;
  transform: translateY(-2px);
}
</style>
</head>
<body>

<header>
  <h1>Admin Dashboard</h1>
  <div class="btn-group">
    <button class="btn-header" onclick="window.location.href='logout.php'">Logout</button>
  </div>
</header>

<div class="container">

  <div id="stats" class="stats-container">
    <div class="stat-card"><div class="stat-title">Total Users</div><div class="stat-value">...</div></div>
    <div class="stat-card"><div class="stat-title">Admins</div><div class="stat-value">...</div></div>
    <div class="stat-card"><div class="stat-title">Total Orders</div><div class="stat-value">...</div></div>
    <div class="stat-card"><div class="stat-title">Pending</div><div class="stat-value">...</div></div>
    <div class="stat-card"><div class="stat-title">Completed</div><div class="stat-value">...</div></div>
  </div>

  <div class="card-container">
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="80" alt="Users">
      <h3>Manage Users</h3>
      <a href="admin_users.php" class="btn">Open</a>
    </div>

    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/1046/1046784.png" width="80" alt="Orders">
      <h3>Manage Orders</h3>
      <a href="admin_orders.php" class="btn">Open</a>
    </div>
  </div>
</div>

<script>
function fetchStats() {
  fetch('admin_stats.php')
    .then(res => res.json())
    .then(data => {
      const values = document.querySelectorAll('.stat-value');
      values[0].textContent = data.totalUsers;
      values[1].textContent = data.totalAdmins;
      values[2].textContent = data.totalOrders;
      values[3].textContent = data.pendingOrders;
      values[4].textContent = data.completedOrders;
    })
    .catch(err => console.error('Error fetching stats:', err));
}

fetchStats();
setInterval(fetchStats, 5000);
</script>

</body>
</html>
