<?php
require_once 'config.php';
session_start();

echo "<h2>🤖 AI Setup & Testing</h2>";

// Check if we have a session
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'USR001';
    echo "<p>✅ Created test session with user ID: USR001</p>";
}

echo "<h3>1. Environment Check</h3>";
$api_key = getenv('OPENAI_API_KEY');
if ($api_key) {
    echo "<p style='color: green;'>✅ OpenAI API Key is set</p>";
    echo "<p><small>Key starts with: " . substr($api_key, 0, 10) . "...</small></p>";
} else {
    echo "<p style='color: red;'>❌ OpenAI API Key is not set</p>";
    echo "<p><strong>To set up AI features:</strong></p>";
    echo "<ol>";
    echo "<li>Get an API key from <a href='https://platform.openai.com/api-keys' target='_blank'>OpenAI Platform</a></li>";
    echo "<li>Set it as an environment variable: <code>OPENAI_API_KEY=your_key_here</code></li>";
    echo "<li>Or add it to your .env file</li>";
    echo "</ol>";
}

echo "<h3>2. Database Check</h3>";
try {
    $stmt = executeQuery($conn, "SELECT COUNT(*) as count FROM items", [], '');
    $item_count = fetchOne($stmt)['count'];
    
    if ($item_count > 0) {
        echo "<p style='color: green;'>✅ Database has $item_count items</p>";
        
        // Show some sample items
        $stmt = executeQuery($conn, "SELECT Item_ID, Item_Name, Item_Type FROM items LIMIT 5", [], '');
        $items = fetchAll($stmt);
        echo "<p><strong>Sample items for testing:</strong></p>";
        echo "<ul>";
        foreach ($items as $item) {
            echo "<li>ID: {$item['Item_ID']} - {$item['Item_Name']} ({$item['Item_Type']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ No items found in database</p>";
        echo "<p>Run <a href='add_sample_data.php'>add_sample_data.php</a> first to add test data</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<h3>3. Test AI Functionality</h3>";

if ($item_count > 0) {
    echo "<p>Testing AI with sample data...</p>";
    
    // Test the fallback function first
    $test_item = ['Item_Name' => 'iPhone 13', 'Item_Type' => 'lost', 'Location' => 'Library'];
    $test_roles = ['finder', 'owner', 'claimant'];
    
    foreach ($test_roles as $role) {
        echo "<h4>Testing role: $role</h4>";
        
        // Simulate POST data
        $_POST['item_id'] = 1;
        $_POST['role'] = $role;
        $_POST['draft'] = 'Test message';
        
        // Capture output
        ob_start();
        include 'ai_reply.php';
        $output = ob_get_clean();
        
        echo "<p><strong>Response:</strong></p>";
        echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
        echo htmlspecialchars($output);
        echo "</pre>";
        
        // Parse and display suggestions
        $data = json_decode($output, true);
        if (isset($data['suggestions']) && is_array($data['suggestions'])) {
            echo "<p><strong>Suggestions:</strong></p>";
            echo "<ul>";
            foreach ($data['suggestions'] as $i => $suggestion) {
                echo "<li>" . htmlspecialchars($suggestion) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>No suggestions returned</p>";
        }
        echo "<hr>";
    }
} else {
    echo "<p>Cannot test AI without items in database. Please add sample data first.</p>";
}

echo "<h3>4. Manual Testing</h3>";
echo "<p>You can test the AI functionality using these methods:</p>";
echo "<ul>";
echo "<li><a href='test_ai_form.html' target='_blank'>Interactive Test Form</a> - Easy to use web form</li>";
echo "<li><a href='test_ai.php' target='_blank'>PHP Test Script</a> - Programmatic testing</li>";
echo "<li>Direct API calls using tools like Postman or curl</li>";
echo "</ul>";

echo "<h3>5. Troubleshooting</h3>";
echo "<p>If you're getting empty suggestions, check:</p>";
echo "<ul>";
echo "<li>✅ OpenAI API key is set correctly</li>";
echo "<li>✅ Database has items (run add_sample_data.php)</li>";
echo "<li>✅ Rate limiting (wait 3 seconds between requests)</li>";
echo "<li>✅ Internet connection for API calls</li>";
echo "<li>✅ Valid item ID in your request</li>";
echo "</ul>";

echo "<h3>6. Sample cURL Command</h3>";
echo "<p>Test the AI directly with this command:</p>";
echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
echo "curl -X POST http://localhost/lostfound/ai_reply.php \\\n";
echo "  -H 'Content-Type: application/x-www-form-urlencoded' \\\n";
echo "  -d 'item_id=1&role=finder&draft=Hello, I found your item'";
echo "</pre>";

echo "<h3>7. Next Steps</h3>";
echo "<p>Once everything is working:</p>";
echo "<ol>";
echo "<li>Test the AI suggestions in the contact form</li>";
echo "<li>Try the advanced search with AI category suggestions</li>";
echo "<li>Test the item name auto-suggestions</li>";
echo "</ol>";

echo "<p><a href='home.php'>← Back to Home</a></p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h2, h3 { color: #333; }
pre { overflow-x: auto; background: #f5f5f5; padding: 10px; border-radius: 5px; }
ul, ol { margin-left: 20px; }
code { background: #f0f0f0; padding: 2px 4px; border-radius: 3px; }
</style>
