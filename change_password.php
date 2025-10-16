<?php
session_start();
$conn = new mysqli("localhost", "root", "", "demand_system");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    // Fetch current password from database
    $stmt = $conn->prepare("SELECT Password FROM users WHERE UserID = ?");
    $stmt->bind_param("i", $userID);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if (!$result) {
        $message = "User not found.";
    } elseif (!password_verify($current, $result['Password'])) {
        $message = "❌ Current password is incorrect.";
    } elseif ($new !== $confirm) {
        $message = "⚠️ New passwords do not match.";
    } elseif (strlen($new) < 6) {
        $message = "⚠️ Password must be at least 6 characters.";
    } else {
        // Hash and update password
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET Password = ? WHERE UserID = ?");
        $update->bind_param("si", $hashed, $userID);

        if ($update->execute()) {
            // Clear session and redirect
            session_destroy();
            echo "<script>
                alert('✅ Password updated successfully! Please log in again.');
                window.location.href = 'login.php';
            </script>";
            exit();
        } else {
            $message = "❌ Error updating password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Change Password | FoodApp</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff8f8;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
}
.container {
    background: white;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    width: 400px;
}
h2 {
    text-align: center;
    color: #d90429;
    margin-bottom: 25px;
}
label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 600;
}
input[type=password] {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 8px;
}
button {
    margin-top: 20px;
    width: 100%;
    background: #d90429;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 8px;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}
button:hover {
    background: #b00322;
}
.message {
    text-align: center;
    margin-bottom: 10px;
    color: #d90429;
    font-weight: 500;
}
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #333;
    text-decoration: none;
}
a:hover { color: #d90429; }
</style>
</head>
<body>
<div class="container">
    <h2>Change Password</h2>
    <?php if (!empty($message)) echo "<div class='message'>$message</div>"; ?>
    <form method="POST" action="">
        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Update Password</button>
    </form>
    <a href="index.php">← Back to Home</a>
</div>
</body>
</html>
    