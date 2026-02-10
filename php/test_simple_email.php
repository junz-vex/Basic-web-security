<?php
// test_simple_email.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Simple Email</h2>";

// Test basic mail() function first
$to = "changhades413@gmail.com";
$subject = "Test Email from PHP";
$message = "This is a test email sent at " . date('Y-m-d H:i:s');
$headers = "From: changhades413@gmail.com\r\n";
$headers .= "Reply-To: changhades413@gmail.com\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

echo "<p>Sending to: $to</p>";
echo "<p>Subject: $subject</p>";

if (mail($to, $subject, $message, $headers)) {
    echo "<p style='color: green;'>✓ Basic PHP mail() function worked!</p>";
} else {
    echo "<p style='color: red;'>✗ Basic PHP mail() failed</p>";
    echo "<p>Check PHP mail log or contact your hosting provider.</p>";
}

// Test PHPMailer
echo "<hr><h3>Testing PHPMailer</h3>";

require 'emailconfig.php';

try {
    $test_otp = "123456";
    $result = OTPMailer::sendOTP($to, $test_otp, "TestUser");
    
    if ($result) {
        echo "<p style='color: green;'>✓ PHPMailer worked!</p>";
    } else {
        echo "<p style='color: red;'>✗ PHPMailer failed</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>PHPMailer Exception: " . $e->getMessage() . "</p>";
}
?>