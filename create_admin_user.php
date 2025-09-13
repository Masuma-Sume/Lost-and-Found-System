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
    
    // Check if admin user already exists
    $check_sql = "SELECT User_ID, Email, Role FROM user WHERE Email = 'admin@bracu.ac.bd'";
    $result = $conn->query($check_sql);
    
    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        echo "✅ Admin user already exists:<br>";
        echo "• User ID: " . $admin['User_ID'] . "<br>";
        echo "• Email: " . $admin['Email'] . "<br>";
        echo "• Role: " . $admin['Role'] . "<br>";
    } else {
        echo "⚠️ Admin user not found. Creating admin user...<br>";
        
        // Create admin user
        $admin_sql = "INSERT INTO user (User_ID, Email, Name, Password, Role, Account_Status) 
                      VALUES ('ADM001', 'admin@bracu.ac.bd', 'System Admin', 
                              '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
                              'admin', 'active')";
        
        if ($conn->query($admin_sql)) {
            echo "✅ Admin user created successfully!<br>";
            echo "• User ID: ADM001<br>";
            echo "• Email: admin@bracu.ac.bd<br>";
            echo "• Password: password (default)<br>";
        } else {
            echo "❌ Error creating admin user: " . $conn->error . "<br>";
        }
    }
    
    // Check if categories exist
    $cat_sql = "SELECT COUNT(*) as count FROM categories";
    $cat_result = $conn->query($cat_sql);
    if ($cat_result) {
        $cat_count = $cat_result->fetch_assoc()['count'];
        echo "<br>📊 Categories in database: $cat_count<br>";
        
        if ($cat_count == 0) {
            echo "⚠️ No categories found. Inserting default categories...<br>";
            
            $categories = ['Electronics', 'Books', 'Accessories', 'Documents', 'Clothing', 'Others'];
            foreach ($categories as $category) {
                $insert_cat = "INSERT INTO categories (Category_Name) VALUES (?)";
                $stmt = $conn->prepare($insert_cat);
                $stmt->bind_param('s', $category);
                if ($stmt->execute()) {
                    echo "✅ Added category: $category<br>";
                } else {
                    echo "❌ Error adding category $category: " . $stmt->error . "<br>";
                }
            }
        }
    }
    
    // Check if badges exist
    $badge_sql = "SELECT COUNT(*) as count FROM badges";
    $badge_result = $conn->query($badge_sql);
    if ($badge_result) {
        $badge_count = $badge_result->fetch_assoc()['count'];
        echo "<br>🏆 Badges in database: $badge_count<br>";
        
        if ($badge_count == 0) {
            echo "⚠️ No badges found. Inserting default badges...<br>";
            
            $badges = [
                ['Honest Finder', 'Awarded for returning a lost item'],
                ['Super Helper', 'Awarded for 5 successful returns'],
                ['Campus Hero', 'Awarded for 10+ successful returns']
            ];
            
            foreach ($badges as $badge) {
                $insert_badge = "INSERT INTO badges (Badge_Name, Badge_Description) VALUES (?, ?)";
                $stmt = $conn->prepare($insert_badge);
                $stmt->bind_param('ss', $badge[0], $badge[1]);
                if ($stmt->execute()) {
                    echo "✅ Added badge: " . $badge[0] . "<br>";
                } else {
                    echo "❌ Error adding badge " . $badge[0] . ": " . $stmt->error . "<br>";
                }
            }
        }
    }
    
    echo "<br><hr>";
    echo "<p><strong>Admin Login Details:</strong></p>";
    echo "<ul>";
    echo "<li><strong>Email:</strong> admin@bracu.ac.bd</li>";
    echo "<li><strong>Password:</strong> password</li>";
    echo "</ul>";
    
    echo "<p><strong>Next steps:</strong></p>";
    echo "<ol>";
    echo "<li>Try logging in at <a href='admin_login.php'>admin_login.php</a></li>";
    echo "<li>Use the credentials above</li>";
    echo "<li>If successful, you can change the password</li>";
    echo "</ol>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>
