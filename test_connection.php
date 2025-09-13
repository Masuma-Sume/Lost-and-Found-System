<?php
// Test database connection
echo "<h2>Database Connection Test</h2>";

// Test 1: Basic MySQL connection without database
echo "<h3>Test 1: Basic MySQL Connection</h3>";
try {
    $conn = new mysqli('127.0.0.1', 'root', '');
    
    if ($conn->connect_error) {
        echo "<p style='color: red;'>❌ Connection failed: " . $conn->connect_error . "</p>";
    } else {
        echo "<p style='color: green;'>✅ MySQL connection successful!</p>";
        
        // Test 2: Check if database exists
        echo "<h3>Test 2: Database Check</h3>";
        $result = $conn->query("SHOW DATABASES LIKE 'lost_and_found'");
        
        if ($result && $result->num_rows > 0) {
            echo "<p style='color: green;'>✅ Database 'lost_and_found' exists!</p>";
            
            // Test 3: Connect to specific database
            echo "<h3>Test 3: Database Connection</h3>";
            $conn->select_db('lost_and_found');
            
            // Check tables
            $tables = $conn->query("SHOW TABLES");
            if ($tables) {
                echo "<p style='color: green;'>✅ Connected to database successfully!</p>";
                echo "<p>Tables found:</p><ul>";
                while ($table = $tables->fetch_array()) {
                    echo "<li>" . $table[0] . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p style='color: orange;'>⚠️ Connected but no tables found</p>";
            }
            
        } else {
            echo "<p style='color: orange;'>⚠️ Database 'lost_and_found' does not exist</p>";
            echo "<p>Available databases:</p><ul>";
            $dbs = $conn->query("SHOW DATABASES");
            while ($db = $dbs->fetch_array()) {
                echo "<li>" . $db[0] . "</li>";
            }
            echo "</ul>";
            
            // Test 4: Create database
            echo "<h3>Test 4: Creating Database</h3>";
            if ($conn->query("CREATE DATABASE IF NOT EXISTS `lost_and_found`")) {
                echo "<p style='color: green;'>✅ Database 'lost_and_found' created successfully!</p>";
            } else {
                echo "<p style='color: red;'>❌ Failed to create database: " . $conn->error . "</p>";
            }
        }
        
        $conn->close();
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Exception: " . $e->getMessage() . "</p>";
}

// Test 5: Check XAMPP status
echo "<h3>Test 5: XAMPP Status Check</h3>";
if (function_exists('exec')) {
    $output = [];
    exec('netstat -an | findstr :3306', $output);
    if (!empty($output)) {
        echo "<p style='color: green;'>✅ MySQL port 3306 is active</p>";
        foreach ($output as $line) {
            echo "<p><code>" . htmlspecialchars($line) . "</code></p>";
        }
    } else {
        echo "<p style='color: red;'>❌ MySQL port 3306 is not active</p>";
        echo "<p>Please start XAMPP and ensure MySQL service is running.</p>";
    }
} else {
    echo "<p style='color: orange;'>⚠️ exec function not available</p>";
}

echo "<hr>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>Make sure XAMPP is running and MySQL service is started</li>";
echo "<li>If database doesn't exist, run: php setup_database.php</li>";
echo "<li>Check that your db_config.php has correct credentials</li>";
echo "</ol>";
?>
