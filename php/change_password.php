<?php
session_start(); // required, because we need user_id
require '../php/db_connection.php';

if (!isset($_SESSION['user_id'])) {
    die("Error: You must be logged in to change your password. <a href='../html/login.html'>Login</a>");
}

$current_password = $_POST['current_password'];
$new_password     = $_POST['new_password'];

// get stored hash
$sql = "SELECT password FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row && password_verify($current_password, $row['password'])) {
    $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $update->bind_param("si", $new_hashed, $_SESSION['user_id']);
    $update->execute();

    // ✅ Show alert and redirect back to profile
    echo "<script>
            alert('Password updated successfully!');
            window.location.href = '../html/profile.php';
          </script>";
} else {
    // ❌ Wrong current password → alert and redirect back
    echo "<script>
            alert('Error: Current password is incorrect.');
            window.location.href = '../html/change_password.html';
          </script>";
}

?>
