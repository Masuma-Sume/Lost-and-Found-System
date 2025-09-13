<?php
// Include database configuration
$db_config = require 'db_config.php';

try {
    // Create connection without database
    $conn = new mysqli($db_config['host'], $db_config['user'], $db_config['pass']);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "✅ Connected to MySQL successfully!<br>";
    
    // Create database
    if ($conn->query("CREATE DATABASE IF NOT EXISTS `lost_and_found`")) {
        echo "✅ Database 'lost_and_found' created/verified successfully!<br>";
    } else {
        throw new Exception("Error creating database: " . $conn->error);
    }
    
    // Select the database
    if ($conn->select_db('lost_and_found')) {
        echo "✅ Database selected successfully!<br>";
    } else {
        throw new Exception("Error selecting database: " . $conn->error);
    }
    
    // Read SQL file and remove the USE statement
    $sql = file_get_contents('setup_database.sql');
    
    // Remove the USE statement and CREATE DATABASE statement since we already handled them
    $sql = preg_replace('/CREATE DATABASE IF NOT EXISTS.*?;/i', '', $sql);
    $sql = preg_replace('/USE.*?;/i', '', $sql);
    
    // Split SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    $success_count = 0;
    $error_count = 0;
    
    foreach ($statements as $statement) {
        if (empty($statement) || strpos($statement, '--') === 0) {
            continue; // Skip comments and empty lines
        }
        
        if ($conn->query($statement)) {
            $success_count++;
            echo "✅ Executed: " . substr($statement, 0, 50) . "...<br>";
        } else {
            $error_count++;
            echo "❌ Error executing: " . substr($statement, 0, 50) . "...<br>";
            echo "Error: " . $conn->error . "<br>";
        }
    }
    
    echo "<br><strong>Setup Complete!</strong><br>";
    echo "✅ Successful statements: $success_count<br>";
    if ($error_count > 0) {
        echo "❌ Failed statements: $error_count<br>";
    }
    
    // Verify tables were created
    $tables = $conn->query("SHOW TABLES");
    if ($tables) {
        echo "<br><strong>Tables created:</strong><br>";
        while ($table = $tables->fetch_array()) {
            echo "• " . $table[0] . "<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}

echo "<br><hr>";
echo "<p><strong>Next steps:</strong></p>";
echo "<ol>";
echo "<li>Try accessing <a href='home.php'>home.php</a> again</li>";
echo "<li>If successful, you should see the dashboard</li>";
echo "<li>If you still get errors, check the error log</li>";
echo "</ol>";
?>
