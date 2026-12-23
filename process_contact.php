<?php
// Disable error display for clean JSON output
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'mailer_config.php';

header('Content-Type: application/json');

// Configuration
$to_email = CONTACT_EMAIL;
$subject_prefix = 'Contact Inquiry -';

// Response array
$response = ['success' => false, 'message' => ''];

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Sanitize and validate inputs
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $company = isset($_POST['company']) ? htmlspecialchars(trim($_POST['company'])) : '';
    $service = isset($_POST['service']) ? htmlspecialchars(trim($_POST['service'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = 'Name is required';
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    
    if (empty($message)) {
        $errors[] = 'Message is required';
    }
    
    // If no errors, process the form
    if (empty($errors)) {
        
        // Prepare email subject
        $email_subject = $subject_prefix . ' ' . ($company ? $company : $name);
        
        // Build HTML email content
        $email_content = '
            <h2>New Contact Form Submission</h2>
            <p>You have received a new inquiry from your website contact form.</p>
            
            <div class="info-box">
                <div class="info-row">
                    <span class="info-label">Name:</span>
                    <span class="info-value">' . htmlspecialchars($name) . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><a href="mailto:' . htmlspecialchars($email) . '">' . htmlspecialchars($email) . '</a></span>
                </div>';
        
        if (!empty($phone)) {
            $email_content .= '
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">' . htmlspecialchars($phone) . '</span>
                </div>';
        }
        
        if (!empty($company)) {
            $email_content .= '
                <div class="info-row">
                    <span class="info-label">Company:</span>
                    <span class="info-value">' . htmlspecialchars($company) . '</span>
                </div>';
        }
        
        if (!empty($service)) {
            $email_content .= '
                <div class="info-row">
                    <span class="info-label">Service Interest:</span>
                    <span class="info-value">' . htmlspecialchars($service) . '</span>
                </div>';
        }
        
        $email_content .= '
            </div>
            
            <h3 style="color: #0A0B0B; margin-top: 30px;">Message:</h3>
            <div class="message-box">
                ' . nl2br(htmlspecialchars($message)) . '
            </div>
            
            <div class="divider"></div>
            
            <p style="font-size: 12px; color: #999;">
                <strong>Submission Details:</strong><br>
                Date: ' . date('F j, Y, g:i a') . '<br>
                IP Address: ' . $_SERVER['REMOTE_ADDR'] . '
            </p>
            
            <a href="mailto:' . htmlspecialchars($email) . '" class="btn">Reply to ' . htmlspecialchars($name) . '</a>
        ';
        
        // Wrap content in email template
        $email_body = get_email_template($email_content, 'New Contact Form Submission');
        
        // Send HTML email using SMTP
        if (smtp_mail($to_email, $email_subject, $email_body, $email, true)) {
            
            // Log the submission
            if (ENABLE_LOGGING) {
                log_message("Contact form submission from {$name} ({$email})", 'contact');
            }
            
            $response['success'] = true;
            $response['message'] = 'Thank you for contacting us! We will get back to you within 24 hours.';
        } else {
            $response['message'] = 'Failed to send email. Please try again later or contact us directly at ' . $to_email;
        }
        
    } else {
        $response['message'] = implode(', ', $errors);
    }
    
} else {
    $response['message'] = 'Invalid request method';
}

echo json_encode($response);
exit;
?>
