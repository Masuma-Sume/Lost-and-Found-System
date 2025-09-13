<?php
require_once 'config.php';
session_start();

$token = $_GET['token'] ?? '';
$success_message = $error_message = '';

if (!$token) { die('Invalid token.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$new_password = $_POST['password'] ?? '';
	$confirm_password = $_POST['confirm_password'] ?? '';
	if (strlen($new_password) < 6) {
		$error_message = 'Password must be at least 6 characters.';
	} elseif ($new_password !== $confirm_password) {
		$error_message = 'Passwords do not match.';
	} else {
		try {
			// Validate token
			$stmt = executeQuery($conn, "SELECT rt.User_ID FROM reset_tokens rt WHERE rt.Token = ? AND rt.Expires_At > NOW()", [$token], 's');
			$row = fetchOne($stmt);
			if (!$row) { $error_message = 'Invalid or expired token.'; }
			else {
				$user_id = $row['User_ID'];
				$hash = password_hash($new_password, PASSWORD_BCRYPT);
				executeQuery($conn, "UPDATE user SET Password = ? WHERE User_ID = ?", [$hash, $user_id], 'ss');
				// Invalidate token
				executeQuery($conn, "DELETE FROM reset_tokens WHERE Token = ?", [$token], 's');
				$success_message = 'Password updated. You can now log in.';
			}
		} catch (Exception $e) {
			$error_message = 'Failed to reset password.';
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Reset Password</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<style>
		body { font-family: 'Merriweather', serif; background: #f5f5f5; margin: 0; padding: 0; }
		.container { max-width: 500px; margin: 60px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 30px; }
		h1 { color: #009688; text-align: center; }
		.form-group { margin-bottom: 18px; }
		label { display: block; margin-bottom: 6px; color: #333; }
		input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1em; }
		button { background: #009688; color: #fff; border: none; padding: 12px 25px; border-radius: 5px; font-size: 1em; cursor: pointer; width: 100%; }
		button:hover { background: #00796B; }
		.success { background: #e0f7fa; color: #00796B; padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
		.error { background: #ffebee; color: #c62828; padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
		.link { text-align:center; margin-top:10px; }
	</style>
</head>
<body>
	<div class="container">
		<h1>Reset Password</h1>
		<?php if ($success_message): ?><div class="success"><?php echo $success_message; ?></div><?php endif; ?>
		<?php if ($error_message): ?><div class="error"><?php echo $error_message; ?></div><?php endif; ?>
		<form method="POST">
			<div class="form-group">
				<label for="password">New Password</label>
				<input type="password" id="password" name="password" required>
			</div>
			<div class="form-group">
				<label for="confirm_password">Confirm Password</label>
				<input type="password" id="confirm_password" name="confirm_password" required>
			</div>
			<button type="submit"><i class="fas fa-save"></i> Update Password</button>
		</form>
		<div class="link"><a href="login.php" style="color:#009688; text-decoration:none;">Back to Login</a></div>
	</div>
</body>
</html>
