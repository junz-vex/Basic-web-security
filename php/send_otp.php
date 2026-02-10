<?php
// send_otp.php - FIXED VERSION
header('Content-Type: application/json');

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log');

try {
    // Check request method
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and validate username from POST
    $input_username = trim($_POST['username'] ?? '');
    
    if (empty($input_username)) {
        throw new Exception('Username is required');
    }

    // Load required files
    require 'db_connection.php';
    require 'emailconfig.php';

    // Check database connection
    if (!$conn || $conn->connect_error) {
        throw new Exception('Database connection failed');
    }

    // DEBUG: Log the input username
    error_log("Input username from POST: " . $input_username);

    // Check if user exists - FIXED: Use $input_username
    $stmt = $conn->prepare("SELECT email, username FROM users WHERE username = ?");
    if (!$stmt) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }
    
    // BIND THE CORRECT VARIABLE
    $stmt->bind_param("s", $input_username);
    
    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }
    
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Double-check with case-insensitive search
        $stmt2 = $conn->prepare("SELECT email, username FROM users WHERE LOWER(username) = LOWER(?)");
        $stmt2->bind_param("s", $input_username);
        $stmt2->execute();
        $result2 = $stmt2->get_result();
        
        if ($result2->num_rows === 0) {
            throw new Exception('No user found with username: ' . $input_username);
        } else {
            $user = $result2->fetch_assoc();
        }
    } else {
        $user = $result->fetch_assoc();
    }
    
    // Extract user data
    $email = $user['email'];
    $db_username = $user['username']; // Use this for database operations
    
    // DEBUG: Log found user
    error_log("Found user - DB Username: " . $db_username . ", Email: " . $email);

    // Generate OTP
    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    error_log("Generated OTP: " . $otp);

    // Set expiry (10 minutes from now)
    $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Store OTP in database - FIXED: Use $db_username
    $updateStmt = $conn->prepare("UPDATE users SET otp = ?, otp_expire = ? WHERE username = ?");
    if (!$updateStmt) {
        throw new Exception('Update prepare failed: ' . $conn->error);
    }
    
    $updateStmt->bind_param("sss", $otp, $expiry, $db_username);
    
    if (!$updateStmt->execute()) {
        throw new Exception('Failed to store OTP: ' . $updateStmt->error);
    }
    
    // Check if OTP was stored
    $checkStmt = $conn->prepare("SELECT otp FROM users WHERE username = ?");
    $checkStmt->bind_param("s", $db_username);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $checkRow = $checkResult->fetch_assoc();
    
    if ($checkRow['otp'] === $otp) {
        error_log("OTP verified as stored in database");
    } else {
        error_log("Warning: OTP may not have been stored correctly");
    }

    // Send OTP email
    try {
        // For testing, always show OTP
        $mailSent = OTPMailer::sendOTP($email, $otp, $db_username);
        
        if ($mailSent) {
            $response = [
                'success' => true, 
                'message' => 'OTP sent to your email',
                // For testing only - remove in production
                'test_info' => [
                    'otp' => $otp,
                    'email' => $email,
                    'expires' => $expiry
                ]
            ];
        } else {
            // Even if email fails, OTP is stored - user can ask for it to be shown
            $response = [
                'success' => true,
                'message' => 'OTP generated. Email may not have been sent.',
                'test_info' => [
                    'otp' => $otp,
                    'email' => $email
                ]
            ];
        }
    } catch (Exception $e) {
        // Email failed but OTP is stored
        $response = [
            'success' => true,
            'message' => 'OTP generated but email failed: ' . $e->getMessage(),
            'test_info' => [
                'otp' => $otp,
                'email' => $email
            ]
        ];
    }

} catch (Exception $e) {
    $response = [
        'success' => false, 
        'message' => $e->getMessage()
    ];
    error_log("send_otp.php Error: " . $e->getMessage());
}

echo json_encode($response);
exit;