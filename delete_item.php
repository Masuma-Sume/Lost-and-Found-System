<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('Location: login.php');
	exit();
}

$user_id = $_SESSION['user_id'];
$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$redirect = 'my_reports.php';

if ($item_id <= 0) {
	header("Location: $redirect");
	exit();
}

// CSRF token setup/validation
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
	// Render confirmation UI
	$token = bin2hex(random_bytes(16));
	$_SESSION['csrf_token'] = $token;
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
		die('Invalid CSRF token.');
	}
	unset($_SESSION['csrf_token']);

	// Ownership check and delete
	try {
		$own = "SELECT User_ID FROM items WHERE Item_ID = ?";
		$stmt = executeQuery($conn, $own, [$item_id], 'i');
		$row = fetchOne($stmt);
		if (!$row) { header("Location: $redirect"); exit(); }
		if ($row['User_ID'] !== $user_id) { die('Unauthorized'); }

		$del = "DELETE FROM items WHERE Item_ID = ? AND User_ID = ?";
		executeQuery($conn, $del, [$item_id, $user_id], 'is');
		header("Location: $redirect");
		exit();
	} catch (Exception $e) {
		die('Failed to delete item.');
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Delete Item</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<style>
		body { font-family: 'Merriweather', serif; background: #f5f5f5; margin: 0; padding: 0; }
		.container { max-width: 520px; margin: 60px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 30px; }
		.h { color: #dc3545; text-align: center; }
		p { text-align: center; color: #444; }
		.actions { display: flex; gap: 10px; justify-content: center; margin-top: 20px; }
		.btn { padding: 10px 18px; border: none; border-radius: 5px; cursor: pointer; font-weight: 700; }
		.btn-danger { background: #dc3545; color: #fff; }
		.btn-secondary { background: #6c757d; color: #fff; text-decoration: none; display: inline-block; }
	</style>
</head>
<body>
	<div class="container">
		<h2 class="h"><i class="fas fa-trash"></i> Delete Item</h2>
		<p>Are you sure you want to permanently delete this item?</p>
		<form method="POST">
			<input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
			<div class="actions">
				<button type="submit" class="btn btn-danger">Yes, Delete</button>
				<a href="view_item.php?id=<?php echo $item_id; ?>" class="btn btn-secondary">Cancel</a>
			</div>
		</form>
	</div>
</body>
</html>
