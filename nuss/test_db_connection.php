<?php
echo "<h2>Testing Database Connection</h2>";

// Include database configuration
require_once 'config/database.php';

if ($pdo) {
    echo "<p style='color: green;'>✓ Database connection successful!</p>";
    
    // Test if tables exist
    try {
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            echo "<p style='color: green;'>✓ Found " . count($tables) . " tables in the database:</p>";
            echo "<ul>";
            foreach ($tables as $table) {
                echo "<li>$table</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color: orange;'>⚠ No tables found. You may need to run the schema.sql file to create the database structure.</p>";
            echo "<p>To create the database, run: mysql -u root -p < database/schema.sql</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Error querying tables: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p style='color: red;'>✗ Database connection failed!</p>";
}

echo "<h2>Testing API Endpoints</h2>";

// Test users API endpoint
$users_api_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/api/users.php';
echo "<p>Testing users API endpoint: <a href='$users_api_url' target='_blank'>$users_api_url</a></p>";

// Test services API endpoint  
$services_api_url = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/api/services.php';
echo "<p>Testing services API endpoint: <a href='$services_api_url' target='_blank'>$services_api_url</a></p>";

echo "<h2>Directory Structure</h2>";
echo "<pre>";
recursiveScan('.');
echo "</pre>";

function recursiveScan($dir, $prefix = '') {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file == '.' || $file == '..') continue;
        
        $path = $dir . DIRECTORY_SEPARATOR . $file;
        if (is_dir($path)) {
            echo "{$prefix}{$file}/\n";
            recursiveScan($path, $prefix . '  ');
        } else {
            echo "{$prefix}{$file}\n";
        }
    }
}

echo "<h2>System Information</h2>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>MySQL Client Version: " . $pdo->getAttribute(PDO::ATTR_CLIENT_VERSION) . "</p>";
echo "<p>MySQL Server Version: " . $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) . "</p>";
?>