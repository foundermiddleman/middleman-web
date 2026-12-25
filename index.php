<?php
// Load configuration
require_once 'path_config.php';
require_once 'config.php';
require_once 'seo_config.php';

// Legacy config array for backward compatibility
$config = [
    'site_name' => SITE_NAME,
    'site_description' => SITE_DESCRIPTION,
    'contact_email' => CONTACT_EMAIL,
    'phone' => SITE_PHONE,
    'address' => SITE_ADDRESS
];

// Include components
include 'includes/header.php';
include 'includes/hero.php';
include 'includes/about.php';
include 'includes/services.php';
include 'includes/brands.php';
include 'includes/products.php';
include 'includes/blog.php';
include 'includes/cta.php';
include 'includes/contact.php';
include 'includes/footer.php';
?>
