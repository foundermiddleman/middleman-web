<?php
// Disable error display for clean JSON output
ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'mailer_config.php';
require_once 'db_config.php';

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
        
        // Save to database
        try {
            $contact_data = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'company' => $company,
                'service_interest' => $service,
                'message' => $message,
                'ip_address' => $_SERVER['REMOTE_ADDR'],
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'status' => 'new',
                'submitted_at' => date('Y-m-d H:i:s')
            ];
            
            $contact_id = db_insert('contact_submissions', $contact_data);
        } catch (Exception $e) {
            // Log error but continue with email sending
            if (ENABLE_LOGGING) {
                log_message("Failed to save contact submission: " . $e->getMessage(), 'error');
            }
        }
        
        // Prepare email subject
        $email_subject = $subject_prefix . ' ' . ($company ? $company : $name);
        
        // Build HTML email content for admin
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
        
        // Send admin notification email
        $admin_email_sent = smtp_mail($to_email, $email_subject, $email_body, $email, true);
        
        // Send thank you email to client
        $client_email_content = '
            <h2>Thank You for Contacting Us!</h2>
            <p>Dear ' . htmlspecialchars($name) . ',</p>
            
            <p>Thank you for reaching out to Middleman Corporates. We have successfully received your inquiry and our team will review your message carefully.</p>
            
            <div class="info-box" style="background-color: #f8f9fa; border-left: 4px solid #DD101B; padding: 20px; margin: 20px 0;">
                <h3 style="color: #0A0B0B; margin-top: 0;">Your Submission Details:</h3>
                <div class="info-row">
                    <span class="info-label">Subject:</span>
                    <span class="info-value">' . (!empty($service) ? htmlspecialchars(ucwords(str_replace('_', ' ', $service))) : 'General Inquiry') . '</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date:</span>
                    <span class="info-value">' . date('F j, Y, g:i a') . '</span>
                </div>
            </div>
            
            <h3 style="color: #0A0B0B;">What Happens Next?</h3>
            <ul style="line-height: 1.8; color: #6E6E6E;">
                <li>Our team will review your inquiry within the next 24 hours</li>
                <li>We will respond to you at <strong>' . htmlspecialchars($email) . '</strong></li>
                <li>One of our corporate supply specialists will reach out to discuss your needs</li>
            </ul>
            
            <div style="background-color: #fff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 20px; margin: 30px 0;">
                <h3 style="color: #0A0B0B; margin-top: 0;">Need Immediate Assistance?</h3>
                <p style="margin-bottom: 15px;">If you have an urgent inquiry, feel free to reach out to us directly:</p>
                <p style="margin: 5px 0;"><strong>📧 Email:</strong> <a href="mailto:' . CONTACT_EMAIL . '" style="color: #DD101B;">' . CONTACT_EMAIL . '</a></p>
                <p style="margin: 5px 0;"><strong>📞 Phone:</strong> ' . SITE_PHONE . '</p>
                <p style="margin: 5px 0;"><strong>📍 Office:</strong> ' . SITE_ADDRESS . '</p>
            </div>
            
            <p>We look forward to working with you and providing the best corporate supply solutions for your business.</p>
            
            <p style="margin-top: 30px;">
                Best regards,<br>
                <strong style="color: #DD101B;">The Middleman Corporates Team</strong>
            </p>
            
            <div class="divider"></div>
            
            <p style="font-size: 12px; color: #999; text-align: center;">
                This is an automated confirmation email. Please do not reply to this email.<br>
                © ' . date('Y') . ' Middleman Corporates. All rights reserved.
            </p>
        ';
        
        $client_email_body = get_email_template($client_email_content, 'Thank You for Contacting Us');
        $client_email_sent = smtp_mail($email, 'Thank You for Contacting Middleman Corporates', $client_email_body, $to_email, true);
        
        if ($admin_email_sent) {
            
            // Log the submission
            if (ENABLE_LOGGING) {
                log_message("Contact form submission from {$name} ({$email}). Admin notified: Yes, Client confirmation: " . ($client_email_sent ? "Yes" : "No"), 'contact');
            }
            
            $response['success'] = true;
            $response['message'] = 'Thank you for contacting us! We\'ve sent a confirmation email to ' . $email . '. We will get back to you within 24 hours.';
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
