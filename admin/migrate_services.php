<?php
/**
 * Migration Script for Services Table
 * Adds slug and content columns
 */

require_once '../db_config.php';

try {
    $pdo = get_db_connection();
    
    echo "<h2>Services Table Migration</h2>";
    echo "<p>Adding slug and content columns to services table...</p>";
    
    // Check if columns already exist
    $columns = $pdo->query("DESCRIBE services")->fetchAll(PDO::FETCH_COLUMN);
    
    // Add slug column if it doesn't exist
    if (!in_array('slug', $columns)) {
        echo "<p>Adding 'slug' column...</p>";
        $pdo->exec("ALTER TABLE services ADD COLUMN slug VARCHAR(200) AFTER title");
        echo "<p style='color: green;'>✅ 'slug' column added successfully!</p>";
        
        // Generate slugs for existing services
        echo "<p>Generating slugs for existing services...</p>";
        $services = $pdo->query("SELECT id, title FROM services")->fetchAll(PDO::FETCH_ASSOC);
        
        $stmt = $pdo->prepare("UPDATE services SET slug = ? WHERE id = ?");
        foreach ($services as $service) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $service['title']), '-'));
            // Make slug unique if duplicate
            $counter = 1;
            $originalSlug = $slug;
            while (true) {
                $exists = $pdo->prepare("SELECT COUNT(*) FROM services WHERE slug = ? AND id != ?");
                $exists->execute([$slug, $service['id']]);
                if ($exists->fetchColumn() == 0) break;
                $slug = $originalSlug . '-' . $counter++;
            }
            $stmt->execute([$slug, $service['id']]);
            echo "<p style='margin-left: 20px;'>- Generated slug for '{$service['title']}': <strong>{$slug}</strong></p>";
        }
        
        // Add unique index
        echo "<p>Adding unique index on slug...</p>";
        $pdo->exec("ALTER TABLE services ADD UNIQUE INDEX idx_slug (slug)");
        echo "<p style='color: green;'>✅ Unique index added!</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ 'slug' column already exists.</p>";
    }
    
    // Add content column if it doesn't exist
    if (!in_array('content', $columns)) {
        echo "<p>Adding 'content' column...</p>";
        $pdo->exec("ALTER TABLE services ADD COLUMN content LONGTEXT AFTER description");
        echo "<p style='color: green;'>✅ 'content' column added successfully!</p>";
    } else {
        echo "<p style='color: orange;'>⚠️ 'content' column already exists.</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✅ Migration completed successfully!</h3>";
    echo "<p><a href='services.php' style='display: inline-block; padding: 10px 20px; background: #DD101B; color: white; text-decoration: none; border-radius: 5px;'>Go to Services Management</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database connection and try again.</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Services Migration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        h2 { color: #333; }
        p { line-height: 1.6; }
    </style>
</head>
<body>
</body>
</html>
