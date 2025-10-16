<?php
require "config.php";
session_start();

// Redirect if logged in
if (isset($_SESSION['user_id'])) {
    $role = strtolower($_SESSION['role'] ?? '');
    if ($role === 'admin') {
        header("Location: admin.php");
        exit;
    } else {
        header("Location: menu.php");
        exit;
    }
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "⚠ Please enter both username and password.";
    } else {
        $stmt = $conn->prepare("SELECT UserID, Username, Password, Role FROM Users WHERE Username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows === 1) {
            $user = $res->fetch_assoc();
            $stored = $user['Password'];

            if (password_verify($password, $stored) || $password === $stored) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['UserID'];
                $_SESSION['username'] = $user['Username'];
                $_SESSION['role'] = strtolower($user['Role']);

                if ($_SESSION['role'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: menu.php");
                }
                exit;
            } else {
                $error = "❌ Invalid username or password.";
            }
        } else {
            $error = "❌ Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | FoodApp</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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

.login-container {
  background: white;
  border-radius: 20px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  padding: 40px;
  width: 400px;
  text-align: center;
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

.btn-login {
  background-color: #d90429;
  color: white;
}
.btn-login:hover {
  background-color: #b00322;
  transform: scale(1.03);
}

.btn-register {
  background: none;
  color: #d90429;
  border: 2px solid #d90429;
  margin-top: 12px;
}
.btn-register:hover {
  background-color: #d90429;
  color: white;
  transform: scale(1.03);
}

.forgot {
  color: #1877f2;
  font-size: 0.9rem;
  cursor: pointer;
  display: inline-block;
  margin-top: 12px;
  transition: color 0.3s ease;
}
.forgot:hover { text-decoration: underline; color: #0a63ce; }

.message {
  margin: 10px 0;
  font-size: 0.9rem;
}
.error { color: #d90429; }
.success { color: green; }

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
</style>
</head>
<body>
<header>
  <div class="brand"><a href="index.php" class="nav-link">← FoodApp</a></div>
</header>

<div class="login-container">
  <h2>Welcome Back!</h2>

  <?php if ($error): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="POST" autocomplete="off">
    <input type="text" name="username" placeholder="Enter username" required>
    <input type="password" name="password" placeholder="Enter password" required>

    <button class="btn-login" type="submit">Log In</button>
    <div class="forgot" id="forgotBtn">Forgot password?</div>
    <button class="btn-register nav-link" type="button" data-href="register.php">Create Account</button>
  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", () => {
  document.body.classList.add("loaded");

  // Smooth transition for navigation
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

  // Simple Facebook-style forgot password
  const forgotBtn = document.getElementById("forgotBtn");
  forgotBtn.addEventListener("click", async () => {
    const { value: username } = await Swal.fire({
      title: "Forgot Password",
      input: "text",
      inputLabel: "Enter your username",
      inputPlaceholder: "Enter your account username",
      showCancelButton: true,
      confirmButtonText: "Recover Password",
      confirmButtonColor: "#d90429",
      cancelButtonColor: "#aaa",
      inputValidator: (value) => {
        if (!value) return "Please enter your username";
      }
    });

    if (username) {
      // Simulate recovery (simple logic)
      Swal.fire({
        icon: "info",
        title: "Password Recovery",
        html: `
          <p>Hi <b>${username}</b>, please contact an administrator or try registering again.</p>
          <p style='font-size:0.9rem;color:#555;'>A more advanced reset system can be added later.</p>
        `,
        confirmButtonColor: "#d90429"
      });
    }
  });
});
</script>
</body>
</html>
