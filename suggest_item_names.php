<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
	echo json_encode([]);
	exit();
}

$q = trim($_GET['q'] ?? '');
if ($q === '' || strlen($q) < 2) {
	echo json_encode([]);
	exit();
}

try {
	$sql = "SELECT DISTINCT Item_Name FROM items WHERE Item_Name LIKE ? ORDER BY Item_Name ASC LIMIT 10";
	$like = $q . '%';
	$stmt = executeQuery($conn, $sql, [$like], 's');
	$res = fetchAll($stmt);
	echo json_encode(array_map(function($r){ return $r['Item_Name']; }, $res));
} catch (Exception $e) {
	echo json_encode([]);
}
