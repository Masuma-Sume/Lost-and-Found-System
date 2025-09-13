<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) { echo json_encode(['suggestions'=>[]]); exit(); }

// Basic rate limit (very simple)
$now = time();
$last = $_SESSION['ai_reply_last'] ?? 0;
if ($now - $last < 3) { echo json_encode(['suggestions'=>[]]); exit(); }
$_SESSION['ai_reply_last'] = $now;

$item_id = intval($_POST['item_id'] ?? 0);
$role = trim($_POST['role'] ?? 'user'); // 'owner' | 'finder' | 'claimant'
$draft = trim($_POST['draft'] ?? '');

if ($item_id <= 0) { echo json_encode(['suggestions'=>[]]); exit(); }

try {
	$stmt = executeQuery($conn, "SELECT Item_Name, Item_Type, Location, Date_Lost_Found FROM items WHERE Item_ID = ?", [$item_id], 'i');
	$item = fetchOne($stmt);
	if (!$item) { echo json_encode(['suggestions'=>[]]); exit(); }
} catch (Exception $e) {
	echo json_encode(['suggestions'=>[]]);
	exit();
}

$apiKey = getenv('OPENAI_API_KEY');

// Fallback suggestions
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
			"Hi, thank you for the update. Let’s arrange a safe on-campus handover.",
			"Hello, I can provide details to verify. Please advise the best time/place."
		];
	}
	return $base;
};

if (!$apiKey) {
	echo json_encode(['suggestions'=>$fallback($role, $item, $draft)]);
	exit();
}

$prompt = [
	['role'=>'system','content'=>
		"You generate brief, polite, safe replies for a university lost-and-found.\n".
		"- 2-3 suggestions, each 1-3 sentences.\n".
		"- No personal info, payments, or external links.\n".
		"- Encourage on-campus, platform-mediated handover and verification.\n".
		"Return JSON as {\"suggestions\":[...]} and nothing else."
	],
	['role'=>'user','content'=>
		json_encode([
			'role'=>$role,
			'item_name'=>$item['Item_Name'],
			'item_type'=>$item['Item_Type'],
			'location'=>$item['Location'],
			'when'=>$item['Date_Lost_Found'],
			'draft'=>$draft,
		], JSON_UNESCAPED_SLASHES)
	]
];

$payload = [
	'model' => 'gpt-4o-mini',
	'messages' => $prompt,
	'response_format' => ['type' => 'json_object']
];

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt_array($ch, [
	CURLOPT_HTTPHEADER => [
		'Authorization: Bearer ' . $apiKey,
		'Content-Type: application/json'
	],
	CURLOPT_POST => true,
	CURLOPT_POSTFIELDS => json_encode($payload),
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_TIMEOUT => 10
]);
$res = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err || !$res) {
	echo json_encode(['suggestions'=>$fallback($role, $item, $draft)]);
	exit();
}

$data = json_decode($res, true);
try {
	$json = json_decode($data['choices'][0]['message']['content'] ?? '{}', true);
	$suggestions = $json['suggestions'] ?? [];
	if (!is_array($suggestions) || empty($suggestions)) { $suggestions = $fallback($role, $item, $draft); }
	echo json_encode(['suggestions'=>$suggestions]);
} catch (\Throwable $e) {
	echo json_encode(['suggestions'=>$fallback($role, $item, $draft)]);
}
