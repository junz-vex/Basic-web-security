<?php
// emailconfig.php - CORRECTED VERSION
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

class OTPMailer {
    // Gmail SMTP Configuration
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_USERNAME = 'changhades413@gmail.com';
    const SMTP_PASSWORD = 'ltuh ddtz jtds dnyw'; // Your app password
    const SMTP_FROM_EMAIL = 'changhades413@gmail.com';
    const SMTP_FROM_NAME = 'Password Reset System';

    // OTP Settings
    const OTP_LENGTH = 6;
    const OTP_EXPIRY_MINUTES = 10;

    /**
     * Send OTP email using PHPMailer
     */
    public static function sendOTP($toEmail, $otp, $username) {
        // Log attempt
        error_log("OTPMailer::sendOTP() called for $toEmail");
        
        try {
            // Load PHPMailer
            $phpmailer_path = __DIR__ . '/PHPMailer/src/';
            
            // Check if PHPMailer exists
            if (!file_exists($phpmailer_path . 'PHPMailer.php')) {
                self::downloadPHPMailer();
            }
            
            require_once $phpmailer_path . 'PHPMailer.php';
            require_once $phpmailer_path . 'Exception.php';
            require_once $phpmailer_path . 'SMTP.php';

            $mail = new PHPMailer(true);

            // SMTP Configuration
            $mail->isSMTP();
            $mail->Host = self::SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = self::SMTP_USERNAME;
            $mail->Password = self::SMTP_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = self::SMTP_PORT;
            
            // Timeout settings
            $mail->Timeout = 30;
            $mail->SMTPKeepAlive = false;
            
            // Debug settings (enable for troubleshooting)
            $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Change to SMTP::DEBUG_OFF when working
            $mail->Debugoutput = function($str, $level) {
                error_log("PHPMailer Debug (Level $level): $str");
            };

            // Sender
            $mail->setFrom(self::SMTP_FROM_EMAIL, self::SMTP_FROM_NAME);
            $mail->addReplyTo(self::SMTP_FROM_EMAIL, self::SMTP_FROM_NAME);
            
            // Recipient
            $mail->addAddress($toEmail, $username);

            // Email content
            $mail->isHTML(true);
            $mail->Subject = 'Your Password Reset OTP Code';
            $mail->Body = self::getHTMLEmailTemplate($username, $otp);
            $mail->AltBody = self::getPlainEmailTemplate($username, $otp);
            
            // Character set
            $mail->CharSet = 'UTF-8';

            // Send email
            error_log("Attempting to send email via PHPMailer...");
            $result = $mail->send();
            
            if ($result) {
                error_log("Email sent successfully to $toEmail");
                return true;
            } else {
                error_log("PHPMailer send() returned false");
                return false;
            }
            
        } catch (Exception $e) {
            error_log("PHPMailer Exception: " . $e->getMessage());
            
            // Fallback: Try using mail() function with proper headers
            error_log("Attempting fallback to mail() function...");
            
            $subject = 'Your Password Reset OTP Code';
            $message = self::getPlainEmailTemplate($username, $otp);
            $headers = "From: " . self::SMTP_FROM_EMAIL . "\r\n" .
                      "Reply-To: " . self::SMTP_FROM_EMAIL . "\r\n" .
                      "Content-Type: text/plain; charset=UTF-8\r\n" .
                      "X-Mailer: PHP/" . phpversion();
            
            // Note: mail() function requires a mail server configured in php.ini
            // In XAMPP, this usually doesn't work without additional setup
            return mail($toEmail, $subject, $message, $headers);
        }
    }
    
    /**
     * Download PHPMailer if missing
     */
    private static function downloadPHPMailer() {
        $phpmailer_path = __DIR__ . '/PHPMailer/src/';
        
        if (!is_dir($phpmailer_path)) {
            mkdir($phpmailer_path, 0777, true);
        }
        
        $files = [
            'PHPMailer.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/PHPMailer.php',
            'Exception.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/Exception.php',
            'SMTP.php' => 'https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/SMTP.php'
        ];
        
        foreach ($files as $filename => $url) {
            $content = @file_get_contents($url);
            if ($content) {
                file_put_contents($phpmailer_path . $filename, $content);
                error_log("Downloaded PHPMailer file: $filename");
            } else {
                error_log("Failed to download PHPMailer file: $filename");
            }
        }
    }

    /**
     * Generate Random OTP
     */
    public static function generateOTP() {
        return str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * HTML Email Template
     */
    private static function getHTMLEmailTemplate($username, $otp) {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                .header { background: #28a745; color: #fff; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .otp { font-size: 32px; font-weight: bold; color: #28a745; text-align: center; padding: 20px; border: 2px dashed #28a745; margin: 20px 0; border-radius: 5px; background: #f8f9fa; }
                .content { padding: 20px; line-height: 1.6; }
                .footer { font-size: 12px; color: #666; text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; }
                .warning { background: #fff3cd; padding: 15px; border-radius: 5px; border: 1px solid #ffeeba; color: #856404; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'><h2>Password Reset OTP</h2></div>
                <div class='content'>
                    <p>Hello <strong>{$username}</strong>,</p>
                    <p>You requested to reset your password. Use the OTP code below to proceed:</p>
                    <div class='otp'>{$otp}</div>
                    <p>This OTP expires in " . self::OTP_EXPIRY_MINUTES . " minutes.</p>
                    <div class='warning'>
                        <strong>Important:</strong>
                        <ul>
                            <li>Do not share this OTP with anyone.</li>
                            <li>If you didn't request a password reset, please ignore this email.</li>
                            <li>For security reasons, this OTP will expire after " . self::OTP_EXPIRY_MINUTES . " minutes.</li>
                        </ul>
                    </div>
                </div>
                <div class='footer'>
                    <p>This is an automated email, please do not reply.</p>
                    <p>&copy; " . date('Y') . " - All rights reserved.</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    /**
     * Plain Text Email
     */
    private static function getPlainEmailTemplate($username, $otp) {
        return "Hello {$username},

You requested a password reset.

Your OTP Code: {$otp}

This OTP expires in " . self::OTP_EXPIRY_MINUTES . " minutes.

IMPORTANT:
- Do not share this OTP with anyone.
- If you didn't request a password reset, please ignore this email.
- For security reasons, this OTP will expire after " . self::OTP_EXPIRY_MINUTES . " minutes.

This is an automated message, please do not reply.

© " . date('Y') . " - All rights reserved.";
    }
}
?>