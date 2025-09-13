<?php
require_once 'config.php';
session_start();

// Set up a test session
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'USR001';
}

echo "<h2>🤖 Simple AI Test</h2>";

// Check if we have items in database
try {
    $stmt = executeQuery($conn, "SELECT COUNT(*) as count FROM items", [], '');
    $item_count = fetchOne($stmt)['count'];
    
    if ($item_count == 0) {
        echo "<p style='color: red;'>❌ No items in database. Please run <a href='add_sample_data.php'>add_sample_data.php</a> first.</p>";
        exit;
    }
    
    echo "<p style='color: green;'>✅ Database has $item_count items</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
    exit;
}

// Test the AI reply function
echo "<h3>Testing AI Reply Function...</h3>";

// Simulate POST data
$_POST['item_id'] = 1;
$_POST['role'] = 'finder';
$_POST['draft'] = 'Hello, I found your item';

echo "<p><strong>Test Parameters:</strong></p>";
echo "<ul>";
echo "<li>Item ID: " . $_POST['item_id'] . "</li>";
echo "<li>Role: " . $_POST['role'] . "</li>";
echo "<li>Draft: " . $_POST['draft'] . "</li>";
echo "</ul>";

// Test rate limiting
$now = time();
$last = $_SESSION['ai_reply_last'] ?? 0;
if ($now - $last < 3) {
    echo "<p style='color: orange;'>⚠️ Rate limited. Waiting " . (3 - ($now - $last)) . " seconds...</p>";
    echo "<p>Refresh this page in a few seconds to test again.</p>";
    exit;
}

// Capture the output from ai_reply.php
ob_start();
include 'ai_reply.php';
$output = ob_get_clean();

echo "<p><strong>AI Reply Output:</strong></p>";
echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
echo htmlspecialchars($output);
echo "</pre>";

// Parse the JSON
$data = json_decode($output, true);
if ($data && isset($data['suggestions'])) {
    if (count($data['suggestions']) > 0) {
        echo "<p style='color: green;'>✅ AI suggestions received:</p>";
        echo "<ul>";
        foreach ($data['suggestions'] as $i => $suggestion) {
            echo "<li><strong>Suggestion " . ($i + 1) . ":</strong> " . htmlspecialchars($suggestion) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ Empty suggestions array</p>";
        
        // Check why it's empty
        echo "<h4>Debugging empty suggestions:</h4>";
        
        // Check API key
        $api_key = getenv('OPENAI_API_KEY');
        if (!$api_key) {
            echo "<p style='color: red;'>❌ No OpenAI API key set</p>";
            echo "<p>The system should still provide fallback suggestions. Let me check...</p>";
        } else {
            echo "<p style='color: green;'>✅ OpenAI API key is set</p>";
        }
        
        // Check if item exists
        try {
            $stmt = executeQuery($conn, "SELECT Item_Name, Item_Type, Location FROM items WHERE Item_ID = ?", [1], 'i');
            $item = fetchOne($stmt);
            if ($item) {
                echo "<p style='color: green;'>✅ Item found: " . $item['Item_Name'] . "</p>";
            } else {
                echo "<p style='color: red;'>❌ No item with ID 1 found</p>";
            }
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ Error checking item: " . $e->getMessage() . "</p>";
        }
    }
} else {
    echo "<p style='color: red;'>❌ Invalid response format</p>";
}

echo "<h3>Manual Test</h3>";
echo "<p>You can also test using this form:</p>";
echo "<form method='POST' action='ai_reply.php' style='background: #f9f9f9; padding: 15px; border-radius: 5px;'>";
echo "<p><label>Item ID: <input type='number' name='item_id' value='1' required></label></p>";
echo "<p><label>Role: <select name='role' required>";
echo "<option value='finder'>Finder</option>";
echo "<option value='owner'>Owner</option>";
echo "<option value='claimant'>Claimant</option>";
echo "</select></label></p>";
echo "<p><label>Draft: <textarea name='draft' placeholder='Your draft message...'></textarea></label></p>";
echo "<p><button type='submit'>Test AI Reply</button></p>";
echo "</form>";

echo "<p><a href='add_sample_data.php'>Add Sample Data</a> | <a href='debug_ai.php'>Full Debug</a></p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h2, h3 { color: #333; }
pre { overflow-x: auto; background: #f5f5f5; padding: 10px; border-radius: 5px; }
ul { margin-left: 20px; }
form { margin: 10px 0; }
input, select, textarea { margin: 5px; padding: 5px; }
button { padding: 8px 15px; background: #009688; color: white; border: none; border-radius: 3px; cursor: pointer; }
</style>
