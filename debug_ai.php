<?php
require_once 'config.php';
session_start();

// Set a test session
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'USR001';
}

echo "<h2>🔍 AI Reply Debug</h2>";

// Test with sample data
$_POST['item_id'] = 1;
$_POST['role'] = 'finder';
$_POST['draft'] = 'Hello, I found your item';

echo "<h3>Test Parameters:</h3>";
echo "<ul>";
echo "<li>Item ID: " . ($_POST['item_id'] ?? 'Not set') . "</li>";
echo "<li>Role: " . ($_POST['role'] ?? 'Not set') . "</li>";
echo "<li>Draft: " . ($_POST['draft'] ?? 'Not set') . "</li>";
echo "<li>Session User ID: " . ($_SESSION['user_id'] ?? 'Not set') . "</li>";
echo "</ul>";

echo "<h3>Environment Check:</h3>";
$api_key = getenv('OPENAI_API_KEY');
if ($api_key) {
    echo "<p style='color: green;'>✅ OpenAI API Key is set (starts with: " . substr($api_key, 0, 10) . "...)</p>";
} else {
    echo "<p style='color: red;'>❌ OpenAI API Key is NOT set</p>";
}

echo "<h3>Database Check:</h3>";
try {
    $stmt = executeQuery($conn, "SELECT Item_ID, Item_Name, Item_Type, Location FROM items WHERE Item_ID = ?", [1], 'i');
    $item = fetchOne($stmt);
    if ($item) {
        echo "<p style='color: green;'>✅ Item found in database:</p>";
        echo "<ul>";
        echo "<li>ID: " . $item['Item_ID'] . "</li>";
        echo "<li>Name: " . $item['Item_Name'] . "</li>";
        echo "<li>Type: " . $item['Item_Type'] . "</li>";
        echo "<li>Location: " . $item['Location'] . "</li>";
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ No item with ID 1 found in database</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<h3>Rate Limiting Check:</h3>";
$now = time();
$last = $_SESSION['ai_reply_last'] ?? 0;
$time_diff = $now - $last;
echo "<p>Last AI request: " . ($last > 0 ? date('Y-m-d H:i:s', $last) : 'Never') . "</p>";
echo "<p>Time since last request: " . $time_diff . " seconds</p>";
if ($time_diff < 3) {
    echo "<p style='color: orange;'>⚠️ Rate limited - need to wait " . (3 - $time_diff) . " more seconds</p>";
} else {
    echo "<p style='color: green;'>✅ Rate limit OK</p>";
}

echo "<h3>Testing AI Reply:</h3>";
echo "<p>Running ai_reply.php with test data...</p>";

// Capture the output
ob_start();
include 'ai_reply.php';
$output = ob_get_clean();

echo "<p><strong>Raw Output:</strong></p>";
echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 5px;'>";
echo htmlspecialchars($output);
echo "</pre>";

// Parse the JSON
$data = json_decode($output, true);
if ($data && isset($data['suggestions'])) {
    echo "<p><strong>Parsed Suggestions:</strong></p>";
    if (is_array($data['suggestions']) && count($data['suggestions']) > 0) {
        echo "<ul>";
        foreach ($data['suggestions'] as $i => $suggestion) {
            echo "<li><strong>Suggestion " . ($i + 1) . ":</strong> " . htmlspecialchars($suggestion) . "</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color: red;'>❌ Empty suggestions array</p>";
    }
} else {
    echo "<p style='color: red;'>❌ Invalid JSON response or no suggestions key</p>";
}

echo "<h3>Fallback Test:</h3>";
// Test the fallback function directly
$fallback = function($role, $item, $draft){
    $base = [];
    if ($role === 'finder') {
        $base = [
            "Hello! I found an item that may be yours. Could you confirm a unique detail to verify ownership?",
            "Hi there, I believe I have your item. When are you available on campus for a handover?",
            "Hello, I think this matches your report. Please share a distinguishing feature so I can verify."
        ];
    } elseif ($role === 'owner' || $role === 'claimant') {
        $base = [
            "Hello! I believe this item might be mine. I can share identifying details to verify.",
            "Hi, thanks for reporting. Could we coordinate a time and place on campus to check?",
            "Hello, I have information that can confirm ownership. Please let me know how to proceed."
        ];
    } else {
        $base = [
            "Hello! Could we coordinate the next steps through the platform?",
            "Hi, thank you for the update. Let's arrange a safe on-campus handover.",
            "Hello, I can provide details to verify. Please advise the best time/place."
        ];
    }
    return $base;
};

$test_item = ['Item_Name' => 'Test Item', 'Item_Type' => 'lost', 'Location' => 'Test Location'];
$fallback_suggestions = $fallback('finder', $test_item, 'Test draft');

echo "<p><strong>Fallback suggestions (should work even without API key):</strong></p>";
echo "<ul>";
foreach ($fallback_suggestions as $i => $suggestion) {
    echo "<li><strong>Fallback " . ($i + 1) . ":</strong> " . htmlspecialchars($suggestion) . "</li>";
}
echo "</ul>";

echo "<h3>Next Steps:</h3>";
if (!$api_key) {
    echo "<p style='color: red;'>1. Set up OpenAI API key to get AI-powered suggestions</p>";
} else {
    echo "<p style='color: green;'>1. ✅ API key is set</p>";
}

if (!$item) {
    echo "<p style='color: red;'>2. Add sample data to database (run add_sample_data.php)</p>";
} else {
    echo "<p style='color: green;'>2. ✅ Database has items</p>";
}

if ($time_diff < 3) {
    echo "<p style='color: orange;'>3. Wait " . (3 - $time_diff) . " seconds before testing again (rate limiting)</p>";
} else {
    echo "<p style='color: green;'>3. ✅ Rate limit OK</p>";
}

echo "<p><a href='test_ai_form.html'>Test with Interactive Form</a> | <a href='setup_ai.php'>Full Setup Guide</a></p>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h2, h3 { color: #333; }
pre { overflow-x: auto; background: #f5f5f5; padding: 10px; border-radius: 5px; }
ul { margin-left: 20px; }
</style>
