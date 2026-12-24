<?php
/**
 * Email Configuration using PHPMailer
 * Credentials loaded from .env file for security
 */

// Load environment variables
require_once __DIR__ . '/env_loader.php';

// Load PHPMailer
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// SMTP Configuration from .env
define('SMTP_HOST', env('SMTP_HOST', 'smtp.hostinger.com'));
define('SMTP_PORT', env('SMTP_PORT', 465));
define('SMTP_USERNAME', env('SMTP_USERNAME', 'sales@middlemancorporates.com'));
define('SMTP_PASSWORD', env('SMTP_PASSWORD', '')); // Loaded from .env
define('SMTP_FROM_EMAIL', env('SMTP_FROM_EMAIL', 'sales@middlemancorporates.com'));
define('SMTP_FROM_NAME', env('SMTP_FROM_NAME', 'Middleman Corporates'));

/**
 * Send email using PHPMailer with SMTP
 */
function smtp_mail($to, $subject, $body, $reply_to = null, $is_html = false) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->SMTPDebug = 0; // Set to 2 for debugging
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL on port 465
        $mail->Port = SMTP_PORT;
        
        // Additional SMTP options to improve deliverability
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        
        // Recipients
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to);
        
        if ($reply_to) {
            $mail->addReplyTo($reply_to);
        } else {
            $mail->addReplyTo(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        }
        
        // Additional headers to avoid spam
        $mail->addCustomHeader('X-Mailer', 'Middleman Corporates Mailer');
        $mail->addCustomHeader('X-Priority', '3');
        $mail->addCustomHeader('X-MSMail-Priority', 'Normal');
        $mail->addCustomHeader('Importance', 'Normal');
        
        // Message ID domain should match sending domain
        $mail->MessageID = sprintf('<%s@%s>', md5(uniqid(time())), 'middlemancorporates.com');
        
        // Content
        $mail->isHTML($is_html);
        $mail->Subject = $subject;
        $mail->Body = $body;
        
        if ($is_html) {
            // Add plain text alternative (required for better deliverability)
            $mail->AltBody = strip_tags(preg_replace('/<br\s*\/?>/i', "\n", $body));
        }
        
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';
        
        $mail->send();
        return true;
        
    } catch (Exception $e) {
        // Log error
        error_log("PHPMailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Generate HTML email template
 */
function get_email_template($content, $title = '') {
    $logo_url = 'https://middlemancorporates.com/logo/middleman_horizontal.png';
    
    return '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($title) . '</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            background-color: #0A0B0B;
            padding: 30px 20px;
            text-align: center;
        }
        .header img {
            max-width: 250px;
            height: auto;
        }
        .content {
            padding: 40px 30px;
            color: #333333;
            line-height: 1.6;
        }
        .content h2 {
            color: #DD101B;
            margin-top: 0;
            font-size: 24px;
        }
        .info-box {
            background-color: #f9f9f9;
            border-left: 4px solid #DD101B;
            padding: 15px 20px;
            margin: 20px 0;
        }
        .info-row {
            margin: 10px 0;
        }
        .info-label {
            font-weight: bold;
            color: #0A0B0B;
            display: inline-block;
            min-width: 120px;
        }
        .info-value {
            color: #666666;
        }
        .message-box {
            background-color: #ffffff;
            border: 1px solid #e0e0e0;
            padding: 20px;
            margin: 20px 0;
            border-radius: 5px;
        }
        .footer {
            background-color: #0A0B0B;
            color: #ffffff;
            padding: 30px 20px;
            text-align: center;
            font-size: 14px;
        }
        .footer a {
            color: #DD101B;
            text-decoration: none;
        }
        .divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #DD101B;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="header">
            <img src="' . $logo_url . '" alt="Middleman Corporates">
        </div>
        
        <!-- Content -->
        <div class="content">
            ' . $content . '
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <p><strong>Middleman Corporates</strong></p>
            <p>Your Trusted Partner for Corporate Supplies</p>
            <p>
                📧 <a href="mailto:sales@middlemancorporates.com">sales@middlemancorporates.com</a><br>
                🌐 <a href="https://middlemancorporates.com">www.middlemancorporates.com</a>
            </p>
            <p style="margin-top: 20px; font-size: 12px; color: #999;">
                © ' . date('Y') . ' Middleman Corporates. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>
    ';
}
?>
