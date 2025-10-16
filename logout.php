<?php
session_start();

// ✅ Clear all session variables
session_unset();

// ✅ Destroy the session
session_destroy();

// ✅ Clear session cookie (important for some browsers)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
//ako na change
// ✅ Start a fresh session to store the message
session_start();
$_SESSION['logout_message'] = "👋 You have been logged out successfully!";

// ✅ Redirect back to login
header("Location: login.php");
exit;
