<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
	header('Location: login.php');
	exit();
}

$current_user_id = $_SESSION['user_id'];
$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($item_id <= 0) {
	header('Location: search.php');
	exit();
}

$success_message = $error_message = '';

try {
	// Get item and owner info
	$sql = "SELECT i.Item_ID, i.Item_Name, i.User_ID AS Owner_ID, u.Email, u.Name FROM items i LEFT JOIN user u ON i.User_ID = u.User_ID WHERE i.Item_ID = ?";
	$stmt = executeQuery($conn, $sql, [$item_id], 'i');
	$item = fetchOne($stmt);
	if (!$item) { header('Location: search.php'); exit(); }
	$owner_id = $item['Owner_ID'];
	if ($owner_id === $current_user_id) {
		$error_message = 'You cannot contact yourself about your own item.';
	}
} catch (Exception $e) {
	$error_message = 'Failed to load item.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error_message) {
	$message = trim($_POST['message'] ?? '');
	if (strlen($message) < 10) {
		$error_message = 'Message must be at least 10 characters.';
	} else {
		$notif = "New message regarding your item '" . $item['Item_Name'] . "': " . $message;
		if (sendNotificationToUser($conn, $owner_id, $item_id, 'system', $notif)) {
			$success_message = 'Your message was sent to the owner.';
		} else {
			$error_message = 'Failed to send the message.';
		}
	}
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Contact Owner</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<style>
		body { font-family: 'Merriweather', serif; background: #f5f5f5; margin: 0; padding: 0; }
		.container { max-width: 650px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 30px; }
		h1 { color: #009688; text-align: center; }
		.form-group { margin-bottom: 18px; }
		label { display: block; margin-bottom: 6px; color: #333; }
		textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1em; min-height: 140px; }
		button { background: #009688; color: #fff; border: none; padding: 12px 25px; border-radius: 5px; font-size: 1em; cursor: pointer; }
		button:hover { background: #00796B; }
		.success { background: #e0f7fa; color: #00796B; padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
		.error { background: #ffebee; color: #c62828; padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
		.meta { color:#555; margin-bottom:10px; }
	</style>
</head>
<body>
	<div class="container">
		<h1>Contact Item Owner</h1>
		<p class="meta">Regarding item: <strong><?php echo htmlspecialchars($item['Item_Name'] ?? ''); ?></strong></p>
		<?php if ($success_message): ?><div class="success"><?php echo $success_message; ?></div><?php endif; ?>
		<?php if ($error_message): ?><div class="error"><?php echo $error_message; ?></div><?php endif; ?>
		<form method="POST">
			<div class="form-group">
				<label for="message">Message to Owner</label>
				<textarea id="message" name="message" placeholder="Write a polite message. Include how to reach you and details that prove your claim." required></textarea>
				<div style="margin-top:8px; display:flex; gap:8px; align-items:center;">
					<button type="button" id="suggestBtn" style="background:#6c757d; color:#fff; border:none; padding:8px 12px; border-radius:5px; cursor:pointer;">
						<i class="fas fa-magic"></i> Suggest Reply
					</button>
					<span id="suggestStatus" style="color:#666; font-size:12px;"></span>
				</div>
			</div>
			<button type="submit"><i class="fas fa-paper-plane"></i> Send Message</button>
		</form>
		<div id="suggestions" style="margin-top:12px;"></div>
		<div style="margin-top:10px;">
			<a href="view_item.php?id=<?php echo $item_id; ?>" style="color:#009688; text-decoration:none;">Back to Item</a>
		</div>
	</div>
    <script>
    const btn = document.getElementById('suggestBtn');
    const statusEl = document.getElementById('suggestStatus');
    const suggWrap = document.getElementById('suggestions');
    btn && btn.addEventListener('click', async () => {
        statusEl.textContent = 'Generating...';
        suggWrap.innerHTML = '';
        try{
            const draft = document.getElementById('message').value || '';
            const form = new FormData();
            form.append('item_id', '<?php echo $item_id; ?>');
            form.append('role', 'claimant');
            form.append('draft', draft);
            const res = await fetch('ai_reply.php', { method:'POST', body: form });
            const data = await res.json();
            const arr = Array.isArray(data.suggestions) ? data.suggestions : [];
            if(arr.length === 0){ statusEl.textContent = 'No suggestions.'; return; }
            statusEl.textContent = '';
            arr.forEach((t,idx)=>{
                const card = document.createElement('div');
                card.style.background = '#f8f9fa';
                card.style.border = '1px solid #eee';
                card.style.borderRadius = '8px';
                card.style.padding = '10px';
                card.style.marginBottom = '8px';
                const p = document.createElement('div');
                p.textContent = t;
                const b = document.createElement('button');
                b.textContent = 'Insert';
                b.style.marginTop = '6px';
                b.style.padding = '6px 10px';
                b.style.background = '#009688';
                b.style.color = '#fff';
                b.style.border = 'none';
                b.style.borderRadius = '4px';
                b.style.cursor = 'pointer';
                b.addEventListener('click', ()=>{
                    document.getElementById('message').value = t;
                });
                card.appendChild(p);
                card.appendChild(b);
                suggWrap.appendChild(card);
            });
        }catch(e){
            statusEl.textContent = 'Suggestion failed.';
        }
    });
    </script>
</body>
</html>
