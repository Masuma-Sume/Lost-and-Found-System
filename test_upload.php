<?php
// Test file upload functionality
echo "<h1>File Upload Test</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>Upload Attempt Results:</h2>";
    echo "<pre>";
    echo "POST data: ";
    print_r($_POST);
    echo "\n\nFILES data: ";
    print_r($_FILES);
    echo "</pre>";
    
    if (isset($_FILES['test_file']) && $_FILES['test_file']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        
        // Create uploads directory if it doesn't exist
        if (!is_dir($upload_dir)) {
            if (mkdir($upload_dir, 0755, true)) {
                echo "<p>Created uploads directory</p>";
            } else {
                echo "<p>Failed to create uploads directory</p>";
            }
        }
        
        $file_name = 'test_' . uniqid() . '_' . basename($_FILES['test_file']['name']);
        $upload_path = $upload_dir . $file_name;
        
        echo "<p>Attempting to move uploaded file to: $upload_path</p>";
        echo "<p>Temporary file location: {$_FILES['test_file']['tmp_name']}</p>";
        
        if (move_uploaded_file($_FILES['test_file']['tmp_name'], $upload_path)) {
            echo "<p style='color:green'>File uploaded successfully to $upload_path</p>";
            echo "<p>File permissions: " . substr(sprintf('%o', fileperms($upload_path)), -4) . "</p>";
        } else {
            echo "<p style='color:red'>Failed to move uploaded file</p>";
            echo "<p>Error code: {$_FILES['test_file']['error']}</p>";
            
            // Check directory permissions
            echo "<p>Upload directory permissions: " . substr(sprintf('%o', fileperms($upload_dir)), -4) . "</p>";
            
            // Check if PHP has write permissions
            if (is_writable($upload_dir)) {
                echo "<p>PHP can write to the uploads directory</p>";
            } else {
                echo "<p>PHP cannot write to the uploads directory</p>";
            }
        }
    } else if (isset($_FILES['test_file'])) {
        echo "<p style='color:red'>Upload error: " . $_FILES['test_file']['error'] . "</p>";
        
        // Translate error code to message
        $upload_errors = array(
            UPLOAD_ERR_OK => "No error",
            UPLOAD_ERR_INI_SIZE => "File exceeds upload_max_filesize directive in php.ini",
            UPLOAD_ERR_FORM_SIZE => "File exceeds MAX_FILE_SIZE directive in the HTML form",
            UPLOAD_ERR_PARTIAL => "File was only partially uploaded",
            UPLOAD_ERR_NO_FILE => "No file was uploaded",
            UPLOAD_ERR_NO_TMP_DIR => "Missing a temporary folder",
            UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk",
            UPLOAD_ERR_EXTENSION => "A PHP extension stopped the file upload"
        );
        
        echo "<p>Error explanation: " . $upload_errors[$_FILES['test_file']['error']] . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>File Upload Test</title>
</head>
<body>
    <form method="POST" enctype="multipart/form-data">
        <p>
            <label>Select a file to upload:</label>
            <input type="file" name="test_file" required>
        </p>
        <p>
            <button type="submit">Upload File</button>
        </p>
    </form>
    
    <hr>
    
    <h2>PHP Configuration</h2>
    <pre>
    <?php
    echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
    echo "post_max_size: " . ini_get('post_max_size') . "\n";
    echo "max_file_uploads: " . ini_get('max_file_uploads') . "\n";
    echo "upload_tmp_dir: " . ini_get('upload_tmp_dir') . "\n";
    echo "file_uploads: " . ini_get('file_uploads') . "\n";
    ?>
    </pre>
</body>
</html>