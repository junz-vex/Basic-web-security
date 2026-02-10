<?php
// Start the session<?php
// Start session if not already active
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Debugging message
error_log("Logging out user: " . (isset($_SESSION['username']) ? $_SESSION['username'] : "No session"));

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Invalidate the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
}

// Add cache control headers
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

// Redirect to login page with confirmation
header("Location: ../html/login.html?loggedout=true");
exit();
?>
