<?php
require_once 'config.php';
session_start();

// Create a test session if not exists
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'USR001'; // Use one of our test users
}

echo "<h2>AI Reply Testing Page</h2>";
echo "<p>Testing AI-powered message suggestions...</p>";

// Test data
$test_cases = [
    [
        'item_id' => 1,
        'role' => 'finder',
        'draft' => 'Hello, I found your item'
    ],
    [
        'item_id' => 2,
        'role' => 'owner',
        'draft' => 'I think this might be mine'
    ],
    [
        'item_id' => 3,
        'role' => 'claimant',
        'draft' => 'Can you help me verify this item?'
    ]
];

echo "<h3>Test Cases:</h3>";

foreach ($test_cases as $i => $test_case) {
    echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
    echo "<h4>Test Case " . ($i + 1) . "</h4>";
    echo "<p><strong>Role:</strong> " . $test_case['role'] . "</p>";
    echo "<p><strong>Draft:</strong> " . $test_case['draft'] . "</p>";
    
    // Simulate the POST request
    $_POST['item_id'] = $test_case['item_id'];
    $_POST['role'] = $test_case['role'];
    $_POST['draft'] = $test_case['draft'];
    
    // Capture the output
    ob_start();
    include 'ai_reply.php';
    $output = ob_get_clean();
    
    echo "<p><strong>AI Response:</strong></p>";
    echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
    echo htmlspecialchars($output);
    echo "</pre>";
    echo "</div>";
}

echo "<h3>Direct API Test:</h3>";
echo "<p>You can also test the AI directly by making a POST request to ai_reply.php with these parameters:</p>";
echo "<ul>";
echo "<li>item_id: Item ID (1, 2, 3, etc.)</li>";
echo "<li>role: 'finder', 'owner', or 'claimant'</li>";
echo "<li>draft: Your draft message</li>";
echo "</ul>";

echo "<h3>Environment Check:</h3>";
$api_key = getenv('OPENAI_API_KEY');
if ($api_key) {
    echo "<p style='color: green;'>✅ OpenAI API Key is set</p>";
} else {
    echo "<p style='color: red;'>❌ OpenAI API Key is not set</p>";
    echo "<p>To use AI features, set the OPENAI_API_KEY environment variable</p>";
}

echo "<h3>Database Check:</h3>";
try {
    $stmt = executeQuery($conn, "SELECT Item_ID, Item_Name, Item_Type FROM items LIMIT 3", [], '');
    $items = fetchAll($stmt);
    if (count($items) > 0) {
        echo "<p style='color: green;'>✅ Database has items for testing</p>";
        echo "<ul>";
        foreach ($items as $item) {
            echo "<li>Item ID: {$item['Item_ID']} - {$item['Item_Name']} ({$item['Item_Type']})</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ No items found in database</p>";
        echo "<p>Run add_sample_data.php first to add test data</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h2, h3 { color: #333; }
pre { overflow-x: auto; }
</style>
