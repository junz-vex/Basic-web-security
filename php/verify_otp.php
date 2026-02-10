<?php
// verify_otp.php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'db_connection.php';

$response = [];

try {
    $username = trim($_POST['username'] ?? '');
    $otp = trim($_POST['otp'] ?? '');

    if (empty($username) || empty($otp)) {
        throw new Exception('Username and OTP are required');
    }

    // Check OTP - Note: your DB might not have these columns yet
    $stmt = $conn->prepare("SELECT otp, otp_expire FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $now = date("Y-m-d H:i:s");
        
        // Check if OTP exists and is valid
        if (!empty($row['otp']) && $row['otp'] === $otp && $now <= $row['otp_expire']) {
            $response = ['success' => true, 'message' => 'OTP verified'];
        } else {
            $response = ['success' => false, 'message' => 'Invalid or expired OTP'];
        }
    } else {
        $response = ['success' => false, 'message' => 'User not found'];
    }

} catch (Exception $e) {
    $response = ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
}

echo json_encode($response);
?>