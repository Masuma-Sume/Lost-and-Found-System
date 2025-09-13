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

$success_message = $error_message = '';

// Fetch item and verify ownership
try {
	$sql = "SELECT * FROM items WHERE Item_ID = ?";
	$stmt = executeQuery($conn, $sql, [$item_id], 'i');
	$item = fetchOne($stmt);
	if (!$item) {
		header('Location: my_reports.php');
		exit();
	}
	if ($item['User_ID'] !== $user_id) {
		die('Unauthorized access.');
	}
} catch (Exception $e) {
	$error_message = 'Failed to load item.';
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$item_name = trim($_POST['item_name'] ?? '');
	$category_id = intval($_POST['category_id'] ?? 0);
	$location = trim($_POST['location'] ?? '');
	$description = trim($_POST['description'] ?? '');
	// Private item details (visible to reporter and admin only)
	$priv_color = trim($_POST['priv_color'] ?? '');
	$priv_brand = trim($_POST['priv_brand'] ?? '');
	$priv_features = trim($_POST['priv_features'] ?? '');
	$priv_value = trim($_POST['priv_value'] ?? '');
	$priv_date_lost = $_POST['priv_date_lost'] ?? '';
	$date_lf = $_POST['date_lf'] ?? '';
	$status = in_array($_POST['status'] ?? 'open', ['open','claimed','closed']) ? $_POST['status'] : 'open';

	// Image upload (optional)
	$image_url = $item['Image_URL'];
	if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === UPLOAD_ERR_OK) {
		$upload_dir = 'uploads/';
		if (!is_dir($upload_dir)) {
			mkdir($upload_dir, 0755, true);
		}
		$ext = strtolower(pathinfo($_FILES['item_image']['name'], PATHINFO_EXTENSION));
		$allowed = ['jpg','jpeg','png','gif'];
		if (in_array($ext, $allowed)) {
			$file_name = uniqid() . '_' . time() . '.' . $ext;
			$path = $upload_dir . $file_name;
			if (move_uploaded_file($_FILES['item_image']['tmp_name'], $path)) {
				$image_url = $path;
			} else {
				$error_message = 'Failed to upload image.';
			}
		} else if (!empty($_FILES['item_image']['name'])) {
			$error_message = 'Invalid image type.';
		}
	}

	if (!$error_message && $item_name && $category_id && $location && $date_lf) {
		try {
			$upd = "UPDATE items SET Item_Name = ?, Category_ID = ?, Location = ?, Description = ?, Date_Lost_Found = ?, Status = ?, Image_URL = ?, Color = ?, Brand = ?, Distinguishing_Features = ?, Approximate_Value = ?, Date_Lost = ? WHERE Item_ID = ? AND User_ID = ?";
			executeQuery($conn, $upd, [$item_name, $category_id, $location, $description, $date_lf, $status, $image_url, $priv_color, $priv_brand, $priv_features, $priv_value, $priv_date_lost, $item_id, $user_id], 'sissssssssssis');
			$success_message = 'Item updated successfully.';
			// Refresh item data
			$stmt = executeQuery($conn, $sql, [$item_id], 'i');
			$item = fetchOne($stmt);
		} catch (Exception $e) {
			$error_message = 'Failed to update item.';
		}
	} else if (!$error_message) {
		$error_message = 'Please fill in all required fields.';
	}
}

// Fetch categories
$categories = $conn->query("SELECT Category_ID, Category_Name FROM categories ORDER BY Category_Name ASC");
?>
<!DOCTYPE html>
<html>
<head>
	<title>Edit Item</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<style>
		body { font-family: 'Merriweather', serif; background: #f5f5f5; margin: 0; padding: 0; }
		.container { max-width: 700px; margin: 40px auto; background: #fff; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); padding: 30px; }
		h1 { color: #009688; text-align: center; }
		.form-group { margin-bottom: 18px; }
		label { display: block; margin-bottom: 6px; color: #333; }
		input, select, textarea { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1em; }
		button { background: #009688; color: #fff; border: none; padding: 12px 25px; border-radius: 5px; font-size: 1em; cursor: pointer; width: 100%; }
		button:hover { background: #00796B; }
		.success { background: #e0f7fa; color: #00796B; padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
		.error { background: #ffebee; color: #c62828; padding: 12px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
		.img-preview { text-align: center; margin-bottom: 10px; }
		.img-preview img { max-width: 100%; border-radius: 8px; }
	</style>
</head>
<body>
	<div class="container">
		<h1>Edit Item</h1>
		<?php if ($success_message): ?><div class="success"><?php echo $success_message; ?></div><?php endif; ?>
		<?php if ($error_message): ?><div class="error"><?php echo $error_message; ?></div><?php endif; ?>
		<form method="POST" enctype="multipart/form-data">
			<div class="form-group">
				<label for="item_name">Item Name *</label>
				<input type="text" id="item_name" name="item_name" value="<?php echo htmlspecialchars($item['Item_Name']); ?>" required>
			</div>
			<div class="form-group" style="border-top:1px solid #eee; padding-top:12px;">
				<label style="font-weight:700;color:#009688;">Private Details (visible to Admin only)</label>
			</div>
			<div class="form-group">
				<label for="priv_color">Color (private)</label>
				<input type="text" id="priv_color" name="priv_color" value="<?php echo htmlspecialchars($item['Color'] ?? ''); ?>">
			</div>
			<div class="form-group">
				<label for="priv_brand">Brand (private)</label>
				<input type="text" id="priv_brand" name="priv_brand" value="<?php echo htmlspecialchars($item['Brand'] ?? ''); ?>">
			</div>
			<div class="form-group">
				<label for="priv_features">Distinguishing Features (private)</label>
				<textarea id="priv_features" name="priv_features" rows="2"><?php echo htmlspecialchars($item['Distinguishing_Features'] ?? ''); ?></textarea>
			</div>
			<div class="form-group">
				<label for="priv_value">Approximate Value (private)</label>
				<input type="text" id="priv_value" name="priv_value" value="<?php echo htmlspecialchars($item['Approximate_Value'] ?? ''); ?>">
			</div>
			<div class="form-group">
				<label for="priv_date_lost">Date Lost (private)</label>
				<input type="date" id="priv_date_lost" name="priv_date_lost" value="<?php echo htmlspecialchars(!empty($item['Date_Lost']) ? date('Y-m-d', strtotime($item['Date_Lost'])) : ''); ?>">
			</div>
			<div class="form-group">
				<label for="category_id">Category *</label>
				<select id="category_id" name="category_id" required>
					<option value="">Select Category</option>
					<?php while($cat = $categories->fetch_assoc()): ?>
						<option value="<?php echo $cat['Category_ID']; ?>" <?php echo ($cat['Category_ID'] == $item['Category_ID']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($cat['Category_Name']); ?></option>
					<?php endwhile; ?>
				</select>
			</div>
			<div class="form-group">
				<label for="location">Location *</label>
				<input type="text" id="location" name="location" value="<?php echo htmlspecialchars($item['Location']); ?>" required>
			</div>
			<div class="form-group">
				<label for="date_lf">Date <?php echo $item['Item_Type'] === 'lost' ? 'Lost' : 'Found'; ?> *</label>
				<input type="date" id="date_lf" name="date_lf" value="<?php echo htmlspecialchars(date('Y-m-d', strtotime($item['Date_Lost_Found']))); ?>" required>
			</div>
			<div class="form-group">
				<label for="description">Description</label>
				<textarea id="description" name="description" rows="3"><?php echo htmlspecialchars($item['Description']); ?></textarea>
			</div>
			<div class="form-group">
				<label for="status">Status</label>
				<select id="status" name="status">
					<option value="open" <?php echo $item['Status']==='open'?'selected':''; ?>>Open</option>
					<option value="claimed" <?php echo $item['Status']==='claimed'?'selected':''; ?>>Claimed</option>
					<option value="closed" <?php echo $item['Status']==='closed'?'selected':''; ?>>Closed</option>
				</select>
			</div>
			<div class="form-group">
				<label for="item_image">Item Image (Optional)</label>
				<div class="img-preview">
					<?php if (!empty($item['Image_URL'])): ?>
						<img src="<?php echo htmlspecialchars($item['Image_URL']); ?>" alt="Current Image" onerror="this.style.display='none'">
					<?php endif; ?>
				</div>
				<input type="file" id="item_image" name="item_image" accept="image/*">
				<small style="color:#666;font-size:12px;">Upload JPG, JPEG, PNG, or GIF files</small>
			</div>
			<button type="submit"><i class="fas fa-save"></i> Save Changes</button>
		</form>
		<div style="margin-top:10px;text-align:center;">
			<a href="view_item.php?id=<?php echo $item_id; ?>" class="btn btn-secondary" style="text-decoration:none;color:#009688;">Back to Item</a>
		</div>
	</div>
</body>
</html>
