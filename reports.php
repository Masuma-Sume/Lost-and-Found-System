<?php
require 'dbconnection.php';

$message = '';
$message_type = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item_id = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';

    if ($item_id <= 0 || $user_id === '') {
        $message = 'Please provide a valid Item ID and User ID.';
        $message_type = 'error';
    } else {
        if ($stmt = $conn->prepare("INSERT INTO Reported_By (Item_ID, User_ID) VALUES (?, ?)")) {
            $stmt->bind_param("is", $item_id, $user_id);
            if ($stmt->execute()) {
                $message = 'Report linked successfully.';
                $message_type = 'success';
            } else {
                $message = 'Failed to link report. Please try again.';
                $message_type = 'error';
            }
            $stmt->close();
        } else {
            $message = 'Database error. Please try again later.';
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Report</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        :root {
            --primary: #009688;
            --primary-dark: #00796B;
            --bg: #f5f5f5;
            --text: #222;
            --muted: #666;
            --border: #e0e0e0;
            --shadow: 0 2px 15px rgba(0,0,0,0.08);
            --success: #28a745;
            --error: #dc3545;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--text); font-family: 'Merriweather', serif; }
        .top-bar { background: var(--primary); color: #fff; padding: 16px 24px; display: flex; align-items: center; gap: 10px; box-shadow: var(--shadow); }
        .top-bar .title { font-size: 20px; font-weight: 700; }
        .container { max-width: 700px; margin: 40px auto; padding: 24px; background: #fff; border-radius: 12px; box-shadow: var(--shadow); }
        h1 { margin: 0 0 10px 0; color: var(--primary); font-size: 24px; }
        p.subtitle { margin: 0 0 24px 0; color: var(--muted); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        label { font-weight: 700; font-size: 0.95rem; }
        input[type="number"], input[type="text"] { padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem; }
        .actions { margin-top: 20px; display: flex; gap: 12px; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; color: #fff; background: var(--primary); display: inline-flex; align-items: center; gap: 8px; font-weight: 700; }
        .btn:hover { background: var(--primary-dark); }
        .message { padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-weight: 600; }
        .message.success { background: #e8f5e9; color: #155724; border: 1px solid #c8e6c9; }
        .message.error { background: #ffebee; color: #721c24; border: 1px solid #f5c6cb; }
        @media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    </head>
<body>
    <div class="top-bar">
        <i class="fas fa-link"></i>
        <div class="title">Link Report</div>
    </div>
    <div class="container">
        <h1><i class="fas fa-paperclip"></i> Link an Item to a Reporter</h1>
        <p class="subtitle">Associate a report entry by specifying the Item ID and the reporting User ID.</p>

        <?php if (!empty($message)): ?>
            <div class="message <?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label for="item_id"><i class="fas fa-box"></i> Item ID</label>
                    <input type="number" id="item_id" name="item_id" min="1" required>
                </div>
                <div class="form-group">
                    <label for="user_id"><i class="fas fa-user"></i> User ID</label>
                    <input type="text" id="user_id" name="user_id" placeholder="e.g., 2012345 or ADM001" required>
                </div>
            </div>
            <div class="actions">
                <button type="submit" class="btn"><i class="fas fa-link"></i> Link Report</button>
                <a href="admin/admin_home.php" class="btn" style="text-decoration:none; background:#6c757d;"><i class="fas fa-home"></i> Dashboard</a>
            </div>
        </form>
    </div>
</body>
</html>
