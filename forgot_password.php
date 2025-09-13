<?php
require_once 'config.php';
session_start();

$success_message = $error_message = '';

// Ensure reset_tokens table exists (id, user_id, token, expires_at)
$conn->query("CREATE TABLE IF NOT EXISTS reset_tokens (
	Token_ID INT AUTO_INCREMENT PRIMARY KEY,
	User_ID VARCHAR(7) NOT NULL,
	Token VARCHAR(64) NOT NULL,
	Expires_At DATETIME NOT NULL,
	INDEX(User_ID),
	FOREIGN KEY (User_ID) REFERENCES user(User_ID) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$email = trim($_POST['email'] ?? '');
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
		$error_message = 'Enter a valid email.';
	} else {
		try {
			// Find user
			$stmt = executeQuery($conn, "SELECT User_ID FROM user WHERE Email = ?", [$email], 's');
			$user = fetchOne($stmt);
			if ($user) {
				$token = bin2hex(random_bytes(16));
				$expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour
				executeQuery($conn, "INSERT INTO reset_tokens (User_ID, Token, Expires_At) VALUES (?, ?, ?)", [$user['User_ID'], $token, $expires], 'sss');
				$link = 'reset_password.php?token=' . urlencode($token);
				// In real deployment, email the link. For now, display success and show link.
				$success_message = 'If the email exists, a reset link has been generated.';
				$success_link = $link;
			} else {
				$success_message = 'If the email exists, a reset link has been generated.';
			}
		} catch (Exception $e) {
			$error_message = 'Failed to start reset process.';
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Forgot Password</title>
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
		<h1>Forgot Password</h1>
		<?php if ($success_message): ?><div class="success"><?php echo $success_message; ?></div><?php endif; ?>
		<?php if ($error_message): ?><div class="error"><?php echo $error_message; ?></div><?php endif; ?>
		<form method="POST">
			<div class="form-group">
				<label for="email">Email</label>
				<input type="email" id="email" name="email" placeholder="you@domain.com" required>
			</div>
			<button type="submit"><i class="fas fa-key"></i> Send Reset Link</button>
		</form>
		<?php if (!empty($success_link)): ?>
			<p class="link">Reset link (dev): <a href="<?php echo htmlspecialchars($success_link); ?>">Open</a></p>
		<?php endif; ?>
		<div class="link"><a href="login.php" style="color:#009688; text-decoration:none;">Back to Login</a></div>
	</div>
</body>
</html>
