<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
	echo json_encode(['category_id'=>null,'category_name'=>null]);
	exit();
}

$name = strtolower(trim($_GET['name'] ?? ''));
if ($name === '') {
	echo json_encode(['category_id'=>null,'category_name'=>null]);
	exit();
}

try {
	// Heuristic keywords map
	$map = [
		'electronics' => ['phone','laptop','tablet','earbud','earphone','headphone','charger','camera','watch','smartwatch','usb','power bank'],
		'books' => ['book','novel','textbook','notebook','journal'],
		'accessories' => ['bag','wallet','purse','key','keychain','belt','glasses','sunglass','umbrella'],
		'documents' => ['id','card','passport','license','document','paper','certificate'],
		'clothing' => ['jacket','hoodie','shirt','tshirt','sweater','cap','hat','scarf'],
		'others' => []
	];

	// Fetch categories
	$cats_stmt = $conn->query("SELECT Category_ID, Category_Name FROM categories");
	$cats = [];
	while ($row = $cats_stmt->fetch_assoc()) {
		$cats[strtolower($row['Category_Name'])] = $row;
	}

	$suggest = 'others';
	foreach ($map as $cat => $keywords) {
		foreach ($keywords as $kw) {
			if (strpos($name, $kw) !== false) { $suggest = $cat; break 2; }
		}
	}

	if (isset($cats[$suggest])) {
		echo json_encode(['category_id' => (int)$cats[$suggest]['Category_ID'], 'category_name' => $cats[$suggest]['Category_Name']]);
	} else {
		echo json_encode(['category_id'=>null,'category_name'=>null]);
	}
} catch (Exception $e) {
	echo json_encode(['category_id'=>null,'category_name'=>null]);
}
