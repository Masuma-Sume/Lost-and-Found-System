<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('Location: login.php');
	exit();
}

$user_id = $_SESSION['user_id'];
$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($item_id <= 0) {
	header('Location: my_reports.php');
	exit();
}

try {
	// Check ownership and current status
	$sql = "SELECT User_ID, Status FROM items WHERE Item_ID = ?";
	$stmt = executeQuery($conn, $sql, [$item_id], 'i');
	$item = fetchOne($stmt);
	if (!$item) { header('Location: my_reports.php'); exit(); }
	if ($item['User_ID'] !== $user_id) { die('Unauthorized'); }

	if ($item['Status'] !== 'closed') {
		$upd = "UPDATE items SET Status = 'closed' WHERE Item_ID = ? AND User_ID = ?";
		executeQuery($conn, $upd, [$item_id, $user_id], 'is');
	}

	header('Location: view_item.php?id=' . $item_id);
	exit();
} catch (Exception $e) {
	die('Failed to update item status.');
}
