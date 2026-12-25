<?php
/**
 * Blog Table Migration Script
 * Run this to create or update the blog_posts table
 */

require_once '../db_config.php';

try {
    $pdo = get_db_connection();
    
    echo "<h2>Blog Table Migration</h2>";
    echo "<hr>";
    
    // Create Blog Posts Table
    $sql = "CREATE TABLE IF NOT EXISTS blog_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        slug VARCHAR(255) UNIQUE NOT NULL,
        excerpt TEXT,
        content LONGTEXT NOT NULL,
        featured_image VARCHAR(255),
        author VARCHAR(100) DEFAULT 'Admin',
        category VARCHAR(100),
        tags TEXT,
        meta_description TEXT,
        is_published TINYINT(1) DEFAULT 0,
        published_at TIMESTAMP NULL,
        views INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_slug (slug),
        INDEX idx_category (category),
        INDEX idx_is_published (is_published),
        INDEX idx_published_at (published_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $pdo->exec($sql);
    echo "✅ Blog posts table created successfully!<br><br>";
    
    // Check if table exists and show structure
    $stmt = $pdo->query("DESCRIBE blog_posts");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Table Structure:</h3>";
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse; font-family: monospace;'>";
    echo "<tr style='background: #f0f0f0;'><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td><strong>{$column['Field']}</strong></td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>" . ($column['Default'] ?? 'NULL') . "</td>";
        echo "<td>{$column['Extra']}</td>";
        echo "</tr>";
    }
    echo "</table><br>";
    
    // Count existing records
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM blog_posts");
    $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    echo "<h3>Current Status:</h3>";
    echo "📊 Total blog posts: <strong>$count</strong><br><br>";
    
    if ($count == 0) {
        echo "💡 <em>No blog posts yet. Go to <a href='blogs.php'>Blog Management</a> to create your first post!</em><br><br>";
    } else {
        echo "📝 <a href='blogs.php'>Manage Blog Posts</a><br><br>";
    }
    
    echo "<hr>";
    echo "🎉 <strong>Migration completed successfully!</strong><br><br>";
    echo "<a href='index.php' style='padding: 10px 20px; background: #DD101B; color: white; text-decoration: none; border-radius: 4px;'>Return to Dashboard</a>";
    
} catch (PDOException $e) {
    echo "❌ <strong>Error:</strong> " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Migration - Middleman Admin</title>
    <style>
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2 { color: #0A0B0B; margin-bottom: 10px; }
        h3 { color: #DD101B; margin-top: 30px; }
        table { background: white; width: 100%; }
        a { color: #DD101B; }
        a:hover { text-decoration: none; }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
</body>
</html>
