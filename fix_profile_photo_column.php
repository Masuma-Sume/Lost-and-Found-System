<?php
// Include database configuration
$db_config = require 'db_config.php';

try {
    // Create connection
    $conn = new mysqli($db_config['host'], $db_config['user'], $db_config['pass'], $db_config['name']);
    
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    echo "✅ Connected to database successfully!<br>";
    
    // Check if Profile_Photo column exists in user table
    $check_column_sql = "SHOW COLUMNS FROM user LIKE 'Profile_Photo'";
    $result = $conn->query($check_column_sql);
    
    if ($result && $result->num_rows > 0) {
        echo "✅ Profile_Photo column already exists in user table<br>";
    } else {
        echo "⚠️ Profile_Photo column not found. Adding it now...<br>";
        
        // Add Profile_Photo column
        $add_column_sql = "ALTER TABLE user ADD COLUMN Profile_Photo VARCHAR(255) NULL AFTER Contact_No";
        
        if ($conn->query($add_column_sql)) {
            echo "✅ Profile_Photo column added successfully!<br>";
        } else {
            echo "❌ Error adding Profile_Photo column: " . $conn->error . "<br>";
        }
    }
    
    // Check if uploads directory exists
    $uploads_dir = 'uploads/';
    if (!is_dir($uploads_dir)) {
        if (mkdir($uploads_dir, 0755, true)) {
            echo "✅ Uploads directory created successfully!<br>";
        } else {
            echo "❌ Error creating uploads directory<br>";
        }
    } else {
        echo "✅ Uploads directory already exists<br>";
    }
    
    // Show current user table structure
    echo "<br><strong>Current user table structure:</strong><br>";
    $columns_sql = "SHOW COLUMNS FROM user";
    $columns_result = $conn->query($columns_sql);
    
    if ($columns_result) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while ($column = $columns_result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $column['Field'] . "</td>";
            echo "<td>" . $column['Type'] . "</td>";
            echo "<td>" . $column['Null'] . "</td>";
            echo "<td>" . $column['Key'] . "</td>";
            echo "<td>" . $column['Default'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<br><hr>";
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ol>";
    echo "<li>Try uploading a profile photo again</li>";
    echo "<li>The error should now be resolved</li>";
    echo "<li>You can upload JPG, JPEG, PNG, or GIF files</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
