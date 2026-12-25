<?php
/**
 * Image Upload Handler
 * Handles image uploads for blog posts and other content
 */

require_once 'auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_FILES['image'])) {
    echo json_encode(['success' => false, 'message' => 'No image file provided']);
    exit;
}

$file = $_FILES['image'];
$upload_type = $_POST['type'] ?? 'blog'; // blog, service, product, etc.

// Validate file
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
$max_size = 5 * 1024 * 1024; // 5MB

if (!in_array($file['type'], $allowed_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.']);
    exit;
}

if ($file['size'] > $max_size) {
    echo json_encode(['success' => false, 'message' => 'File too large. Maximum size is 5MB.']);
    exit;
}

if ($file['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'Upload error: ' . $file['error']]);
    exit;
}

// Create upload directory if it doesn't exist
$upload_dir = "../uploads/{$upload_type}/";
if (!file_exists($upload_dir)) {
    if (!mkdir($upload_dir, 0777, true)) {
        echo json_encode(['success' => false, 'message' => 'Failed to create upload directory']);
        exit;
    }
}

// Check if directory is writable
if (!is_writable($upload_dir)) {
    echo json_encode(['success' => false, 'message' => 'Upload directory is not writable. Path: ' . realpath($upload_dir)]);
    exit;
}

// Generate unique filename
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid() . '_' . time() . '.' . $extension;
$filepath = $upload_dir . $filename;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $filepath)) {
    // Set file permissions
    chmod($filepath, 0644);
    
    // Return relative URL
    $url = "/uploads/{$upload_type}/" . $filename;
    
    echo json_encode([
        'success' => true,
        'message' => 'Image uploaded successfully',
        'url' => $url,
        'filename' => $filename
    ]);
} else {
    $error = error_get_last();
    echo json_encode([
        'success' => false, 
        'message' => 'Failed to move uploaded file',
        'debug' => [
            'tmp_name' => $file['tmp_name'],
            'destination' => $filepath,
            'tmp_exists' => file_exists($file['tmp_name']),
            'dir_writable' => is_writable($upload_dir),
            'error' => $error ? $error['message'] : 'No error info'
        ]
    ]);
}
?>
