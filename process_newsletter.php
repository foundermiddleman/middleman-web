<?php
require_once 'config.php';
require_once 'mailer_config.php';

// Configuration
$to_email = NEWSLETTER_EMAIL;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = isset($_POST['newsletter_email']) ? filter_var(trim($_POST['newsletter_email']), FILTER_SANITIZE_EMAIL) : '';
    
    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        
        // Log subscriber
        if (ENABLE_LOGGING) {
            log_message("Newsletter subscription: {$email}", 'newsletter');
        }
        
        // Build HTML email content
        $email_content = '
            <h2>🎉 New Newsletter Subscriber</h2>
            <p>Someone just subscribed to your newsletter!</p>
            
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Email Address:</span>
                    <span class="info-value"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Subscription Date:</span>
                    <span class="info-value">' . date('F j, Y, g:i a') . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">IP Address:</span>
                    <span class="info-value">' . $_SERVER['REMOTE_ADDR'] . '</span>
                </div>
            </div>
            
            <p style="margin-top: 30px;">
                Add this subscriber to your mailing list to keep them updated with news, offers, and updates from Middleman Corporates.
            </p>
        ';
        
        $subject = 'New Newsletter Subscriber - Middleman Corporates';
        $email_body = get_email_template($email_content, 'New Newsletter Subscriber');
        
        smtp_mail($to_email, $subject, $email_body, null, true);
        
        // Redirect back with success message
        header('Location: index.php?newsletter=success#contact');
        exit;
    }
}

// If validation fails, redirect back
header('Location: index.php?newsletter=error#contact');
exit;
?>
