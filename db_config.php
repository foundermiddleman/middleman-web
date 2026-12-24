<?php
/**
 * Database Configuration
 * Connects to MySQL database
 */

require_once __DIR__ . '/env_loader.php';

// Database configuration from .env
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'middleman_db'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));

/**
 * Get database connection
 */
function get_db_connection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            die("Database connection failed. Please check your configuration.");
        }
    }
    
    return $pdo;
}

/**
 * Execute a query and return results
 */
function db_query($sql, $params = []) {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/**
 * Get single row
 */
function db_get_row($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetch();
}

/**
 * Get all rows
 */
function db_get_all($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetchAll();
}

/**
 * Get single value (first column of first row)
 */
function db_get_value($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt->fetchColumn();
}

/**
 * Insert and return last insert ID
 */
function db_insert($table, $data) {
    $pdo = get_db_connection();
    $fields = array_keys($data);
    $placeholders = array_map(function($field) { return ":$field"; }, $fields);
    
    $sql = "INSERT INTO $table (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $placeholders) . ")";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($data);
    
    return $pdo->lastInsertId();
}

/**
 * Update records
 */
function db_update($table, $data, $where, $whereParams = []) {
    $pdo = get_db_connection();
    $fields = [];
    $values = [];
    
    // Build SET clause with positional parameters
    foreach (array_keys($data) as $field) {
        $fields[] = "$field = ?";
        $values[] = $data[$field];
    }
    
    // Merge SET values with WHERE values
    $allParams = array_merge($values, $whereParams);
    
    $sql = "UPDATE $table SET " . implode(', ', $fields) . " WHERE $where";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($allParams);
    
    return $stmt->rowCount();
}

/**
 * Delete records
 */
function db_delete($table, $where, $whereParams = []) {
    $pdo = get_db_connection();
    $sql = "DELETE FROM $table WHERE $where";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($whereParams);
    
    return $stmt->rowCount();
}
?>
