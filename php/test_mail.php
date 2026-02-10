<?php
// test_email.php
require 'emailconfig.php';

$test_email = 'changhades413@gmail.com'; // Use your own email for testing
$test_username = 'TestUser';
$test_otp = '123456';

try {
    echo "<h2>Testing Email Configuration</h2>";
    echo "<p>Sending to: $test_email</p>";
    
    $result = OTPMailer::sendOTP($test_email, $test_otp, $test_username);
    
    if ($result) {
        echo "<p style='color: green;'><strong>✓ Email sent successfully!</strong></p>";
        echo "<p>Check your inbox for OTP: $test_otp</p>";
    } else {
        echo "<p style='color: red;'><strong>✗ Failed to send email</strong></p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
}
?>