<?php
session_start();
require "config.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id !== $_SESSION['user_id']) {
        $conn->query("DELETE FROM Users WHERE UserID = $id");
        $_SESSION['message'] = "✅ User deleted successfully.";
    } else {
        $_SESSION['message'] = "⚠️ You cannot delete your own account.";
    }
    header("Location: admin_users.php");
    exit();
}

// Handle add user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($fullname && $username && $password && $role) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO Users (FullName, Username, Password, Role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $username, $hashed, $role);
        if ($stmt->execute()) {
            $_SESSION['message'] = "✅ New user added successfully.";
        } else {
            $_SESSION['message'] = "⚠️ Username already exists or database error.";
        }
    } else {
        $_SESSION['message'] = "⚠️ Please fill in all fields.";
    }
    header("Location: admin_users.php");
    exit();
}

// Filters
$search = $_GET['search'] ?? '';
$roleFilter = $_GET['role'] ?? 'all';
$sql = "SELECT * FROM Users WHERE 1";

if ($roleFilter !== 'all') $sql .= " AND Role = '$roleFilter'";
if (!empty($search)) $sql .= " AND Username LIKE '%$search%'";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>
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

header button {
  background: white;
  color: #c8102e;
  border: none;
  padding: 10px 18px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

header button:hover {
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

/* === Top Bar === */
.top-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  flex-wrap: wrap;
  gap: 10px;
}

select, input[type="text"] {
  padding: 10px 12px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 15px;
  transition: all 0.3s ease;
}

select:focus, input[type="text"]:focus {
  border-color: #c8102e;
  box-shadow: 0 0 5px rgba(200,16,46,0.4);
}

/* === Buttons === */
button {
  padding: 9px 15px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

.add-btn {
  background: #c8102e;
  color: white;
}
.add-btn:hover {
  background: #a50f26;
  transform: translateY(-2px);
}

.delete-btn {
  background: #dc3545;
  color: white;
}
.delete-btn:hover {
  background: #c82333;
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

tr:hover {
  background: #fff5f5;
  transition: 0.2s;
}

/* === Role Badges === */
.role-badge {
  display: inline-block;
  padding: 6px 14px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.85rem;
  color: white;
}
.role-admin { background: #c8102e; }
.role-user { background: #007bff; }

.no-users {
  color: gray;
  text-align: center;
  padding: 25px;
  font-style: italic;
}
</style>
</head>
<body>

<header>
  <h1>Manage Users</h1>
  <div>
    <button onclick="window.location.href='admin.php'">Back</button>
    <button onclick="window.location.href='logout.php'">Logout</button>
  </div>
</header>

<div class="container">
  <div class="top-bar">
    <form method="GET" action="admin_users.php" class="filter-container">
      <select name="role">
        <option value="all" <?= $roleFilter === 'all' ? 'selected' : '' ?>>All Roles</option>
        <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
        <option value="user" <?= $roleFilter === 'user' ? 'selected' : '' ?>>User</option>
      </select>
      <input type="text" name="search" placeholder="Search username" value="<?= htmlspecialchars($search) ?>">
      <button type="submit" class="add-btn">Search</button>
    </form>
    <button class="add-btn" onclick="showAddUser()">Add User</button>
  </div>

  <table>
    <tr>
      <th>User ID</th>
      <th>Full Name</th>
      <th>Username</th>
      <th>Role</th>
      <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= $row['UserID'] ?></td>
        <td><?= htmlspecialchars($row['FullName']) ?></td>
        <td><?= htmlspecialchars($row['Username']) ?></td>
        <td>
          <span class="role-badge role-<?= strtolower($row['Role']) ?>">
            <?= ucfirst($row['Role']) ?>
          </span>
        </td>
        <td>
          <?php if ($row['UserID'] != $_SESSION['user_id']) { ?>
            <button class="delete-btn" onclick="confirmDelete(<?= $row['UserID'] ?>)">Delete</button>
          <?php } else { ?><span style="color:gray;">—</span><?php } ?>
        </td>
      </tr>
      <?php } ?>
    <?php else: ?>
      <tr><td colspan="5" class="no-users">No users found.</td></tr>
    <?php endif; ?>
  </table>
</div>

<script>
function confirmDelete(id) {
  Swal.fire({
    title: "Delete User?",
    text: "This action cannot be undone.",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#dc3545",
    cancelButtonColor: "#6c757d",
    confirmButtonText: "Yes, delete"
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "admin_users.php?delete=" + id;
    }
  });
}

function showAddUser() {
  Swal.fire({
    title: "Add New User",
    html: `
      <form id="addForm" method="POST" action="admin_users.php">
        <input type="hidden" name="add_user" value="1">
        <input name="fullname" placeholder="Full Name" required style="margin:8px;width:90%;padding:8px;border-radius:6px;border:1px solid #ccc;"><br>
        <input name="username" placeholder="Username" required style="margin:8px;width:90%;padding:8px;border-radius:6px;border:1px solid #ccc;"><br>
        <input type="password" name="password" placeholder="Password" required style="margin:8px;width:90%;padding:8px;border-radius:6px;border:1px solid #ccc;"><br>
        <select name="role" style="margin:8px;width:90%;padding:8px;border-radius:6px;border:1px solid #ccc;">
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </form>`,
    showCancelButton: true,
    confirmButtonText: "Add User",
    confirmButtonColor: "#c8102e",
    focusConfirm: false,
    preConfirm: () => {
      document.getElementById("addForm").submit();
    }
  });
}

<?php if (!empty($_SESSION['message'])): ?>
Swal.fire({
  icon: 'info',
  title: '<?= $_SESSION['message'] ?>',
  timer: 2000,
  showConfirmButton: false
});
<?php unset($_SESSION['message']); endif; ?>
</script>

</body>
</html>
