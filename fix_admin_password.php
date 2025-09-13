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
    
    // Generate a new password hash for "password"
    $new_password = "password";
    $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    echo "🔐 Generated new password hash for: $new_password<br>";
    echo "📝 Hash: " . substr($new_hash, 0, 50) . "...<br>";
    
    // Update admin user password
    $update_sql = "UPDATE user SET Password = ? WHERE Email = 'admin@bracu.ac.bd'";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param('s', $new_hash);
    
    if ($stmt->execute()) {
        echo "✅ Admin password updated successfully!<br>";
        
        // Verify the password works
        if (password_verify($new_password, $new_hash)) {
            echo "✅ Password verification test passed!<br>";
        } else {
            echo "❌ Password verification test failed!<br>";
        }
        
        // Show current admin user details
        $check_sql = "SELECT User_ID, Email, Role, Account_Status FROM user WHERE Email = 'admin@bracu.ac.bd'";
        $result = $conn->query($check_sql);
        
        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            echo "<br><strong>Admin User Details:</strong><br>";
            echo "• User ID: " . $admin['User_ID'] . "<br>";
            echo "• Email: " . $admin['Email'] . "<br>";
            echo "• Role: " . $admin['Role'] . "<br>";
            echo "• Status: " . $admin['Account_Status'] . "<br>";
        }
        
    } else {
        echo "❌ Error updating admin password: " . $stmt->error . "<br>";
    }
    
    echo "<br><hr>";
    echo "<p><strong>Updated Admin Login Details:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Email:</strong> admin@bracu.ac.bd</li>";
    echo "<li><strong>Password:</strong> password</li>";
    echo "</ul>";
    
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ol>";
    echo "<li>Try logging in at <a href='admin_login.php'>admin_login.php</a></li>";
    echo "<li>Use the credentials above</li>";
    echo "<li>The password should now work correctly</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
