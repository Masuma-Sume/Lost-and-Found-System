<?php
require_once 'config.php';

echo "<h2>Adding Sample Data to Database</h2>";

try {
    // Check if admin user exists
    $admin_check = executeQuery($conn, "SELECT User_ID FROM user WHERE Role = 'admin'", [], '');
    $admin_result = $admin_check->get_result();
    
    if ($admin_result->num_rows == 0) {
        echo "<p>❌ No admin user found. Please run setup_admin.php first.</p>";
        exit;
    }
    
    $admin = $admin_result->fetch_assoc();
    $admin_id = $admin['User_ID'];
    
    echo "<p>✅ Admin user found: $admin_id</p>";
    
    // 1. Add more sample users
    echo "<h3>Adding Sample Users...</h3>";
    
    $sample_users = [
        ['USR001', 'ahmed.hasan@bracu.ac.bd', 'Ahmed Hasan', '01712345678', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR002', 'fatima.rahman@bracu.ac.bd', 'Fatima Rahman', '01712345679', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR003', 'karim.ali@bracu.ac.bd', 'Karim Ali', '01712345680', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR004', 'nusrat.ahmed@bracu.ac.bd', 'Nusrat Ahmed', '01712345681', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR005', 'sakib.hossain@bracu.ac.bd', 'Sakib Hossain', '01712345682', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR006', 'tahmina.khan@bracu.ac.bd', 'Tahmina Khan', '01712345683', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR007', 'rafiq.islam@bracu.ac.bd', 'Rafiq Islam', '01712345684', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR008', 'sabrina.akhtar@bracu.ac.bd', 'Sabrina Akhtar', '01712345685', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR009', 'imran.chowdhury@bracu.ac.bd', 'Imran Chowdhury', '01712345686', password_hash('user123', PASSWORD_DEFAULT)],
        ['USR010', 'nasrin.begum@bracu.ac.bd', 'Nasrin Begum', '01712345687', password_hash('user123', PASSWORD_DEFAULT)]
    ];
    
    foreach ($sample_users as $user) {
        $check_user = executeQuery($conn, "SELECT User_ID FROM user WHERE User_ID = ?", [$user[0]], 's');
        if ($check_user->get_result()->num_rows == 0) {
            $insert_user = "INSERT INTO user (User_ID, Email, Name, Contact_No, Password, Role, Account_Status) 
                           VALUES (?, ?, ?, ?, ?, 'user', 'active')";
            executeQuery($conn, $insert_user, $user, 'sssss');
            echo "<p>✅ Added user: {$user[2]} ({$user[1]})</p>";
        } else {
            echo "<p>⚠️ User already exists: {$user[2]}</p>";
        }
    }
    
    // 2. Add more categories
    echo "<h3>Adding More Categories...</h3>";
    
    $categories = [
        'Jewelry', 'Sports Equipment', 'Stationery', 'Keys', 'Bags', 
        'Wallets', 'ID Cards', 'Glasses', 'Watches', 'Headphones'
    ];
    
    foreach ($categories as $category) {
        $check_cat = executeQuery($conn, "SELECT Category_ID FROM categories WHERE Category_Name = ?", [$category], 's');
        if ($check_cat->get_result()->num_rows == 0) {
            executeQuery($conn, "INSERT INTO categories (Category_Name) VALUES (?)", [$category], 's');
            echo "<p>✅ Added category: $category</p>";
        }
    }
    
    // 3. Add sample items (reports)
    echo "<h3>Adding Sample Items/Reports...</h3>";
    
    // Get category IDs
    $cat_result = executeQuery($conn, "SELECT Category_ID, Category_Name FROM categories", [], '');
    $categories_data = [];
    while ($cat = $cat_result->get_result()->fetch_assoc()) {
        $categories_data[$cat['Category_Name']] = $cat['Category_ID'];
    }
    
    // BRAC University locations with coordinates
    $locations = [
        ['Main Campus Library', 23.7944, 90.4078],
        ['Academic Building A', 23.7945, 90.4079],
        ['Academic Building B', 23.7946, 90.4080],
        ['Cafeteria', 23.7947, 90.4081],
        ['Student Center', 23.7948, 90.4082],
        ['Parking Lot', 23.7949, 90.4083],
        ['Sports Complex', 23.7950, 90.4084],
        ['Computer Lab', 23.7951, 90.4085],
        ['Auditorium', 23.7952, 90.4086],
        ['Garden Area', 23.7953, 90.4087]
    ];
    
    $sample_items = [
        // Lost Items
        ['iPhone 13 Pro', 'lost', 'Electronics', 'Main Campus Library', 'Black iPhone 13 Pro with cracked screen protector. Last seen in the quiet study area.', 'Black', 'Apple', 'Cracked screen protector, black case with university logo', '80000', '2024-01-15', 'USR001'],
        ['MacBook Air', 'lost', 'Electronics', 'Computer Lab', 'Silver MacBook Air 13-inch. Has a sticker of BRAC University on the back.', 'Silver', 'Apple', 'BRAC University sticker, small dent on left corner', '120000', '2024-01-14', 'USR002'],
        ['Textbook - Data Structures', 'lost', 'Books', 'Academic Building A', 'Introduction to Data Structures textbook by Mark Allen Weiss. Has my notes written in pencil.', 'Blue', 'Pearson', 'Pencil notes on pages 50-80, bookmark on page 45', '2500', '2024-01-13', 'USR003'],
        ['Student ID Card', 'lost', 'Documents', 'Cafeteria', 'BRAC University Student ID card. Name: Ahmed Hasan, ID: 20101234', 'White', 'BRAC University', 'Photo ID, valid until 2024', '500', '2024-01-12', 'USR001'],
        ['Nike Backpack', 'lost', 'Bags', 'Student Center', 'Black Nike backpack with laptop compartment. Has a small tear on the side pocket.', 'Black', 'Nike', 'Small tear on side pocket, laptop compartment', '3500', '2024-01-11', 'USR004'],
        ['Samsung Galaxy Buds', 'lost', 'Electronics', 'Sports Complex', 'White Samsung Galaxy Buds Pro. Left earbud has a small scratch.', 'White', 'Samsung', 'Small scratch on left earbud, comes with charging case', '15000', '2024-01-10', 'USR005'],
        ['Calculus Notebook', 'lost', 'Stationery', 'Academic Building B', 'Spiral-bound notebook with calculus notes. Cover has a math formula written on it.', 'Blue', 'Generic', 'Math formula on cover, spiral binding', '200', '2024-01-09', 'USR006'],
        ['Gold Ring', 'lost', 'Jewelry', 'Garden Area', 'Gold ring with small diamond. Belonged to my grandmother.', 'Gold', 'Unknown', 'Small diamond, gold band, sentimental value', '15000', '2024-01-08', 'USR007'],
        ['Bicycle Key', 'lost', 'Keys', 'Parking Lot', 'Silver bicycle key with a small keychain of a cat.', 'Silver', 'Generic', 'Cat keychain, silver color', '100', '2024-01-07', 'USR008'],
        ['Prescription Glasses', 'lost', 'Glasses', 'Auditorium', 'Black frame prescription glasses. Left lens has a small crack.', 'Black', 'Ray-Ban', 'Left lens cracked, black frame', '8000', '2024-01-06', 'USR009'],
        
        // Found Items
        ['iPhone 12', 'found', 'Electronics', 'Main Campus Library', 'Found an iPhone 12 in the library. It was on silent mode and I found it under a table.', 'Blue', 'Apple', 'Blue color, no case, some scratches on back', '60000', '2024-01-15', 'USR010'],
        ['Wallet', 'found', 'Wallets', 'Cafeteria', 'Found a brown leather wallet near the food counter. Contains some cash and cards.', 'Brown', 'Unknown', 'Leather wallet, contains cash and cards', '2000', '2024-01-14', 'USR001'],
        ['Textbook - Physics', 'found', 'Books', 'Academic Building A', 'Found a physics textbook in the classroom. No name written inside.', 'Green', 'McGraw Hill', 'No name inside, some highlighting', '3000', '2024-01-13', 'USR002'],
        ['Student ID Card', 'found', 'Documents', 'Student Center', 'Found a student ID card on the floor near the entrance.', 'White', 'BRAC University', 'Student ID, no name visible in photo', '500', '2024-01-12', 'USR003'],
        ['Laptop Charger', 'found', 'Electronics', 'Computer Lab', 'Found a laptop charger plugged into the wall. No one claimed it after 2 hours.', 'Black', 'Dell', 'Dell charger, black cable', '3000', '2024-01-11', 'USR004'],
        ['Water Bottle', 'found', 'Others', 'Sports Complex', 'Found a blue water bottle in the gym. Has some stickers on it.', 'Blue', 'Nike', 'Blue bottle with stickers', '500', '2024-01-10', 'USR005'],
        ['Pen Drive', 'found', 'Electronics', 'Academic Building B', 'Found a 32GB pen drive on the desk. No label or identification.', 'Black', 'SanDisk', '32GB capacity, black color', '800', '2024-01-09', 'USR006'],
        ['Earrings', 'found', 'Jewelry', 'Garden Area', 'Found a pair of silver earrings near the fountain. They look expensive.', 'Silver', 'Unknown', 'Silver earrings, expensive looking', '5000', '2024-01-08', 'USR007'],
        ['Car Keys', 'found', 'Keys', 'Parking Lot', 'Found car keys with a Toyota logo keychain. Keys were on the ground.', 'Silver', 'Toyota', 'Toyota keychain, car keys', '2000', '2024-01-07', 'USR008'],
        ['Sunglasses', 'found', 'Glasses', 'Auditorium', 'Found black sunglasses on a seat. They were left behind after an event.', 'Black', 'Ray-Ban', 'Black frame, dark lenses', '4000', '2024-01-06', 'USR009']
    ];
    
    foreach ($sample_items as $item) {
        $category_id = $categories_data[$item[2]] ?? 1;
        $location_data = $locations[array_rand($locations)];
        
        $insert_item = "INSERT INTO items (User_ID, Item_Name, Item_Type, Category_ID, Location, Latitude, Longitude, 
                        Description, Color, Brand, Distinguishing_Features, Approximate_Value, Date_Lost, 
                        Date_Reported, Status, Approval_Status) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'open', 'approved')";
        
        $item_data = [
            $item[10], // User_ID
            $item[0],  // Item_Name
            $item[1],  // Item_Type
            $category_id, // Category_ID
            $location_data[0], // Location
            $location_data[1], // Latitude
            $location_data[2], // Longitude
            $item[4],  // Description
            $item[5],  // Color
            $item[6],  // Brand
            $item[7],  // Distinguishing_Features
            $item[8],  // Approximate_Value
            $item[9]   // Date_Lost
        ];
        
        executeQuery($conn, $insert_item, $item_data, 'sssisddssssss');
        echo "<p>✅ Added item: {$item[0]} ({$item[1]})</p>";
    }
    
    // 4. Add sample claims
    echo "<h3>Adding Sample Claims...</h3>";
    
    // Get some item IDs for claims
    $items_result = executeQuery($conn, "SELECT Item_ID, Item_Name, Item_Type FROM items WHERE Item_Type = 'found' LIMIT 5", [], '');
    $found_items = $items_result->get_result()->fetch_all(MYSQLI_ASSOC);
    
    $sample_claims = [
        ['This is my iPhone 12. I can describe the case and the wallpaper.', '{"case_color": "blue", "wallpaper": "mountain", "last_app": "WhatsApp"}', 85],
        ['I lost this wallet yesterday. It has my student ID and some cash inside.', '{"cash_amount": "500", "cards": ["student_id", "debit_card"], "location_lost": "cafeteria"}', 90],
        ['This is my physics textbook. I can show you my notes and highlighting.', '{"highlighted_pages": [45, 67, 89], "notes_color": "blue", "bookmark_page": 78}', 75],
        ['I lost my student ID card. I can provide my student number and photo.', '{"student_number": "20101234", "photo_description": "wearing glasses", "valid_until": "2024-12-31"}', 95],
        ['This is my laptop charger. I can describe the exact model and where I lost it.', '{"laptop_model": "Dell Inspiron", "lost_location": "computer_lab", "time_lost": "2pm"}', 80]
    ];
    
    for ($i = 0; $i < count($found_items) && $i < count($sample_claims); $i++) {
        $item = $found_items[$i];
        $claim = $sample_claims[$i];
        $claimant_id = 'USR00' . ($i + 1);
        
        $insert_claim = "INSERT INTO claims (Item_ID, Claimant_ID, Claim_Status, Claim_Description, 
                         Verification_Answers, Verification_Score, Created_At) 
                         VALUES (?, ?, 'pending', ?, ?, ?, NOW())";
        
        executeQuery($conn, $insert_claim, [
            $item['Item_ID'],
            $claimant_id,
            $claim[0],
            $claim[1],
            $claim[2]
        ], 'isssi');
        
        echo "<p>✅ Added claim for: {$item['Item_Name']} by $claimant_id</p>";
    }
    
    // 5. Add sample notifications
    echo "<h3>Adding Sample Notifications...</h3>";
    
    $notifications = [
        ['USR001', 1, 'match', 'A potential match found for your lost iPhone 13 Pro!'],
        ['USR002', 2, 'claim', 'Someone has claimed your found MacBook Air. Please review the claim.'],
        ['USR003', 3, 'status_update', 'Your lost textbook report has been approved by admin.'],
        ['USR004', 4, 'reward', 'You have earned 50 points for helping return a lost item!'],
        ['USR005', 5, 'system', 'Welcome to BRAC University Lost & Found System!'],
        ['USR006', 6, 'match', 'A similar item to your lost notebook has been found.'],
        ['USR007', 7, 'claim', 'Your claim for the found gold ring is under review.'],
        ['USR008', 8, 'status_update', 'Your lost bicycle key report status has been updated.'],
        ['USR009', 9, 'reward', 'Congratulations! You have earned the "Honest Finder" badge.'],
        ['USR010', 10, 'system', 'Your account has been successfully verified.']
    ];
    
    foreach ($notifications as $notification) {
        $insert_notification = "INSERT INTO notifications (User_ID, Item_ID, Type, Message, Is_Read, Created_At) 
                               VALUES (?, ?, ?, ?, 0, NOW())";
        
        executeQuery($conn, $insert_notification, $notification, 'siis');
        echo "<p>✅ Added notification for: {$notification[0]}</p>";
    }
    
    // 6. Add sample rewards
    echo "<h3>Adding Sample Rewards...</h3>";
    
    $rewards = [
        ['USR001', 1, 50, 1, 'awarded'],
        ['USR002', 2, 100, 2, 'awarded'],
        ['USR003', 3, 25, 1, 'pending'],
        ['USR004', 4, 75, 1, 'awarded'],
        ['USR005', 5, 50, 1, 'pending']
    ];
    
    foreach ($rewards as $reward) {
        $insert_reward = "INSERT INTO rewards (User_ID, Item_ID, Points, Badge_ID, Status, Created_At) 
                         VALUES (?, ?, ?, ?, ?, NOW())";
        
        executeQuery($conn, $insert_reward, $reward, 'siiis');
        echo "<p>✅ Added reward for: {$reward[0]} - {$reward[2]} points</p>";
    }
    
    // 7. Update user rewards summary
    echo "<h3>Updating User Rewards Summary...</h3>";
    
    $users = ['USR001', 'USR002', 'USR003', 'USR004', 'USR005'];
    foreach ($users as $user_id) {
        $total_points = 0;
        $points_result = executeQuery($conn, "SELECT SUM(Points) as total FROM rewards WHERE User_ID = ? AND Status = 'awarded'", [$user_id], 's');
        $points_data = $points_result->get_result()->fetch_assoc();
        $total_points = $points_data['total'] ?? 0;
        
        $upsert_rewards = "INSERT INTO user_rewards (User_ID, Total_Points) VALUES (?, ?) 
                          ON DUPLICATE KEY UPDATE Total_Points = VALUES(Total_Points)";
        executeQuery($conn, $upsert_rewards, [$user_id, $total_points], 'si');
        echo "<p>✅ Updated rewards for $user_id: $total_points points</p>";
    }
    
    // 8. Add location hotspots
    echo "<h3>Adding Location Hotspots...</h3>";
    
    foreach ($locations as $location) {
        $count_result = executeQuery($conn, "SELECT COUNT(*) as count FROM items WHERE Location = ?", [$location[0]], 's');
        $count = $count_result->get_result()->fetch_assoc()['count'];
        
        $insert_hotspot = "INSERT INTO location_hotspots (Location_Name, Latitude, Longitude, Item_Count) 
                          VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE Item_Count = VALUES(Item_Count)";
        
        executeQuery($conn, $insert_hotspot, [$location[0], $location[1], $location[2], $count], 'sddi');
        echo "<p>✅ Updated hotspot: {$location[0]} - $count items</p>";
    }
    
    echo "<h3>✅ Sample Data Added Successfully!</h3>";
    echo "<p><strong>Summary:</strong></p>";
    echo "<ul>";
    echo "<li>10 sample users added</li>";
    echo "<li>10 additional categories added</li>";
    echo "<li>20 sample items (10 lost, 10 found) added</li>";
    echo "<li>5 sample claims added</li>";
    echo "<li>10 sample notifications added</li>";
    echo "<li>5 sample rewards added</li>";
    echo "<li>10 location hotspots updated</li>";
    echo "</ul>";
    
    echo "<p><strong>Test Credentials:</strong></p>";
    echo "<ul>";
    echo "<li>Admin: admin@bracu.ac.bd / admin123</li>";
    echo "<li>Users: usr001@bracu.ac.bd to usr010@bracu.ac.bd / user123</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>
