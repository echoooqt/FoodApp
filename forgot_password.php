<?php
require "config.php";
session_start();

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($username === '' || $newPassword === '' || $confirmPassword === '') {
        $error = "⚠ Please fill in all fields.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "⚠ Passwords do not match.";
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT UserID FROM Users WHERE Username = ? LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            // Update password
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE Users SET Password = ? WHERE Username = ?");
            $update->bind_param("ss", $hashed, $username);

            if ($update->execute()) {
                $success = "✅ Password has been reset successfully! You can now log in.";
            } else {
                $error = "❌ Something went wrong. Please try again.";
            }
        } else {
            $error = "⚠ Username not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Forgot Password</title>
  <style>
    /* General Layout */
    body {
      background: linear-gradient(135deg, #ff914d, #d6001c);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
      font-family: "Poppins", sans-serif;
      overflow: hidden;
    }

    .reset-container {
      background: white;
      border-radius: 16px;
      padding: 40px 30px;
      width: 370px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.2);
      text-align: center;
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
    }

    .reset-container h2 {
      margin: 0 0 12px;
      color: #d6001c;
      font-size: 1.6rem;
      font-weight: 700;
    }

    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      margin: 10px 0;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 15px;
      box-sizing: border-box;
      transition: 0.3s;
    }

    input:focus {
      border-color: #d6001c;
      outline: none;
      box-shadow: 0 0 6px rgba(214, 0, 28, 0.3);
    }

    .btn {
      display: block;
      width: 100%;
      padding: 12px;
      border-radius: 25px;
      border: none;
      font-weight: 600;
      font-size: 1rem;
      cursor: pointer;
      margin-top: 12px;
      transition: all 0.3s ease;
    }

    .btn-reset {
      background: #d6001c;
      color: white;
    }
    .btn-reset:hover {
      background: #b30018;
      transform: scale(1.03);
    }

    .btn-back {
      background: none;
      color: #d6001c;
      border: 2px solid #d6001c;
    }
    .btn-back:hover {
      background: #d6001c;
      color: white;
      transform: scale(1.03);
    }

    .message {
      margin-top: 10px;
      font-size: 0.9rem;
      animation: fadeIn 0.5s ease;
    }
    .error { color: red; }
    .success { color: green; }

    /* Animations */
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(40px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    /* Page Transition */
    .fade-out {
      animation: fadeOut 0.5s ease forwards;
    }

    @keyframes fadeOut {
      to {
        opacity: 0;
        transform: translateY(20px);
      }
    }

    a {
      color: #d6001c;
      text-decoration: none;
    }

  </style>
</head>
<body>

  <div class="reset-container">
    <h2>Reset Your Password</h2>

    <?php if ($error): ?>
      <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" id="resetForm">
      <input type="text" name="username" placeholder="Enter your username" required>
      <input type="password" name="new_password" placeholder="Enter new password" required>
      <input type="password" name="confirm_password" placeholder="Confirm new password" required>
      <button type="submit" class="btn btn-reset">Reset Password</button>
      <button type="button" class="btn btn-back" onclick="animateAndGo('login.php')">Back to Login</button>
    </form>
  </div>

  <script>
    function animateAndGo(target) {
      document.body.classList.add("fade-out");
      setTimeout(() => {
        window.location.href = target;
      }, 400);
    }
  </script>

</body>
</html>
