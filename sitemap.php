<?php
/**
 * Dynamic Sitemap Generator
 * Automatically generates sitemap with all pages, services, and blog posts
 */

require_once 'path_config.php';
require_once 'db_config.php';

// Set header to XML
header('Content-Type: application/xml; charset=utf-8');

// Get base URL
$base_url = FULL_URL;

// Get all active services
$services = db_get_all("SELECT slug, updated_at FROM services WHERE is_active = 1 AND slug IS NOT NULL ORDER BY display_order ASC");

// Get all published blog posts
$blogs = db_get_all("SELECT slug, updated_at, published_at FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC");

// Get current date
$current_date = date('Y-m-d');

// Start XML
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// Homepage
echo "    <url>\n";
echo "        <loc>{$base_url}/</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>daily</changefreq>\n";
echo "        <priority>1.0</priority>\n";
echo "    </url>\n";

// About Page
echo "    <url>\n";
echo "        <loc>{$base_url}/about.php</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>monthly</changefreq>\n";
echo "        <priority>0.9</priority>\n";
echo "    </url>\n";

// Services Page
echo "    <url>\n";
echo "        <loc>{$base_url}/services-page.php</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>weekly</changefreq>\n";
echo "        <priority>0.9</priority>\n";
echo "    </url>\n";

// Individual Service Pages
foreach ($services as $service) {
    $service_url = $base_url . '/service.php?slug=' . urlencode($service['slug']);
    $lastmod = !empty($service['updated_at']) ? date('Y-m-d', strtotime($service['updated_at'])) : $current_date;
    
    echo "    <url>\n";
    echo "        <loc>{$service_url}</loc>\n";
    echo "        <lastmod>{$lastmod}</lastmod>\n";
    echo "        <changefreq>monthly</changefreq>\n";
    echo "        <priority>0.7</priority>\n";
    echo "    </url>\n";
}

// Brands Page
echo "    <url>\n";
echo "        <loc>{$base_url}/brands.php</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>weekly</changefreq>\n";
echo "        <priority>0.9</priority>\n";
echo "    </url>\n";

// Products Page
echo "    <url>\n";
echo "        <loc>{$base_url}/products.php</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>weekly</changefreq>\n";
echo "        <priority>0.9</priority>\n";
echo "    </url>\n";

// Blog Listing Page
echo "    <url>\n";
echo "        <loc>{$base_url}/blogs.php</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>daily</changefreq>\n";
echo "        <priority>0.9</priority>\n";
echo "    </url>\n";

// Individual Blog Posts
foreach ($blogs as $blog) {
    $blog_url = $base_url . '/blog.php?slug=' . urlencode($blog['slug']);
    $lastmod = !empty($blog['updated_at']) ? date('Y-m-d', strtotime($blog['updated_at'])) : $current_date;
    
    echo "    <url>\n";
    echo "        <loc>{$blog_url}</loc>\n";
    echo "        <lastmod>{$lastmod}</lastmod>\n";
    echo "        <changefreq>weekly</changefreq>\n";
    echo "        <priority>0.6</priority>\n";
    echo "    </url>\n";
}

// Contact Page
echo "    <url>\n";
echo "        <loc>{$base_url}/contact.php</loc>\n";
echo "        <lastmod>{$current_date}</lastmod>\n";
echo "        <changefreq>monthly</changefreq>\n";
echo "        <priority>0.8</priority>\n";
echo "    </url>\n";

// Close XML
echo '</urlset>';
?>
