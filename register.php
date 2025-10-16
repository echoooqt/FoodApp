<?php
require "config.php";
session_start();

$error = '';
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['user_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = 'Customer'; // default role

    if (empty($fullname) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = "⚠ Please fill out all fields.";
    } elseif ($password !== $confirm_password) {
        $error = "⚠ Passwords do not match.";
    } else {
        $stmt = $conn->prepare("SELECT UserID FROM Users WHERE Username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            $error = "⚠ Username already exists. Please choose another.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO Users (FullName, Username, Password, Role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fullname, $username, $hashed_password, $role);

            if ($stmt->execute()) {
                $success = true;
            } else {
                $error = "❌ Something went wrong. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account | Food App</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(120deg, #fff5f6, #ffe3e7);
  height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  opacity: 0;
  transition: opacity 0.8s ease-in-out;
}
body.loaded { opacity: 1; }
.fade-out { opacity: 0; transition: opacity 0.5s ease; }

.register-container {
  background: white;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  padding: 40px;
  width: 400px;
  text-align: center;
  position: relative;
  overflow: hidden;
  animation: slideIn 0.7s ease;
}
@keyframes slideIn {
  from { transform: translateY(40px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

h2 {
  color: #d90429;
  margin-bottom: 25px;
  font-weight: 700;
}

input {
  width: 100%;
  padding: 12px 15px;
  margin: 10px 0;
  border: 1.5px solid #ccc;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.3s ease;
}
input:focus {
  border-color: #d90429;
  outline: none;
}

button {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 25px;
  font-size: 1rem;
  font-weight: 600;
  margin-top: 15px;
  cursor: pointer;
  transition: background-color 0.3s ease, transform 0.2s ease;
}

.btn-create {
  background-color: #d90429;
  color: white;
}
.btn-create:hover {
  background-color: #b00322;
  transform: scale(1.03);
}

.btn-back {
  background: none;
  color: #d90429;
  border: 2px solid #d90429;
  margin-top: 12px;
}
.btn-back:hover {
  background-color: #d90429;
  color: white;
  transform: scale(1.03);
}

.message {
  margin: 10px 0;
  font-size: 0.9rem;
}
.error { color: #d90429; }

header {
  position: absolute;
  top: 20px;
  left: 30px;
}
.brand {
  font-weight: 700;
  color: #d90429;
  font-size: 1.4rem;
}
.brand a {
  text-decoration: none;
  color: #d90429;
}

.success-card {
  display: none;
  text-align: center;
  padding: 30px;
  animation: fadeIn 0.6s ease forwards;
}
.success-card.show { display: block; }

@keyframes fadeIn {
  from { opacity: 0; transform: scale(0.9); }
  to { opacity: 1; transform: scale(1); }
}

.checkmark {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  display: inline-block;
  position: relative;
  box-shadow: 0 0 0 4px #c3f3d7;
  background-color: #28a7451a;
  margin-bottom: 20px;
}
.checkmark::after {
  content: '';
  position: absolute;
  left: 22px;
  top: 10px;
  width: 20px;
  height: 35px;
  border-right: 4px solid #28a745;
  border-bottom: 4px solid #28a745;
  transform: rotate(45deg);
  opacity: 0;
  animation: checkmark 0.6s ease forwards 0.3s;
}
@keyframes checkmark {
  to { opacity: 1; }
}

.success-text {
  font-size: 1.3rem;
  font-weight: 600;
  color: #28a745;
  margin-bottom: 8px;
}
.redirect-text {
  font-size: 0.95rem;
  color: #555;
}
@media (max-width: 450px) {
  .register-container { width: 90%; padding: 30px; }
  h2 { font-size: 1.3rem; }
}
</style>
</head>
<body>
<header>
  <div class="brand"><a href="index.php" class="nav-link">← FoodApp</a></div>
</header>

<div class="register-container">
  <?php if (!$success): ?>
    <h2>Create New Account</h2>
    <?php if ($error): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off" id="registerForm">
      <input type="text" name="fullname" placeholder="Enter fullname" required>
      <input type="text" name="user_name" placeholder="Enter username" required>
      <input type="password" name="password" placeholder="Enter password" required>
      <input type="password" name="confirm_password" placeholder="Confirm password" required>

      <button class="btn-create" type="submit">Create Account</button>
      <button class="btn-back nav-link" type="button" data-href="login.php">Already have an Account?</button>
    </form>
  <?php else: ?>
    <div class="success-card show">
      <div class="checkmark"></div>
      <div class="success-text">Account Created Successfully!</div>
      <div class="redirect-text"></div>
    </div>
    <script>
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 2000);
    </script>
  <?php endif; ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("loaded");

  document.querySelectorAll(".nav-link").forEach(el => {
    el.addEventListener("click", e => {
      e.preventDefault();
      const href = el.dataset.href || el.getAttribute("href");
      if (!href) return;
      document.body.classList.remove("loaded");
      document.body.classList.add("fade-out");
      setTimeout(() => window.location.href = href, 400);
    });
  });
});
</script>
</body>
</html>
