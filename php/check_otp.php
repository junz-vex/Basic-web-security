<?php
// check_otp.php
require 'db_connection.php';

$username = $_GET['username'] ?? 'testuser'; // Change to your test username

$stmt = $conn->prepare("SELECT username, email, otp, otp_expire FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>OTP Status for: $username</h2>";

if ($row = $result->fetch_assoc()) {
    echo "<pre>";
    print_r($row);
    echo "</pre>";
    
    if ($row['otp']) {
        echo "<p style='color: green;'>✓ OTP is stored: " . $row['otp'] . "</p>";
        echo "<p>Expires: " . $row['otp_expire'] . "</p>";
        
        $now = date('Y-m-d H:i:s');
        echo "<p>Current time: $now</p>";
        
        if ($now > $row['otp_expire']) {
            echo "<p style='color: red;'>✗ OTP has expired!</p>";
        } else {
            echo "<p style='color: green;'>✓ OTP is still valid</p>";
        }
    } else {
        echo "<p style='color: orange;'>No OTP stored for this user</p>";
    }
} else {
    echo "<p style='color: red;'>User not found: $username</p>";
}
?>