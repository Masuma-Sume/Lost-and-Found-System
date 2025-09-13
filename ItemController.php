<?php

class ItemController extends Controller {
    
    public function index() {
        $this->requireAuth();
        
        $itemModel = new Item();
        $categoryModel = new Category();
        
        $recentLost = $itemModel->findByType('lost', 6);
        $recentFound = $itemModel->findByType('found', 6);
        $categories = $categoryModel->getPopularCategories(8);
        
        $this->render('items/index', [
            'recent_lost' => $recentLost,
            'recent_found' => $recentFound,
            'categories' => $categories
        ]);
    }
    
    public function view($id) {
        $this->requireAuth();
        
        $itemModel = new Item();
        $item = $itemModel->find($id);
        
        if (!$item) {
            $this->render('error', ['message' => 'Item not found']);
            return;
        }
        
        $claimModel = new Claim();
        $claims = $claimModel->findByItem($id);
        
        $this->render('items/view', [
            'item' => $item,
            'claims' => $claims
        ]);
    }
    
    public function search() {
        $this->requireAuth();
        
        $itemModel = new Item();
        $categoryModel = new Category();
        
        $query = $_GET['q'] ?? '';
        $filters = [
            'type' => $_GET['type'] ?? '',
            'category' => $_GET['category'] ?? '',
            'status' => $_GET['status'] ?? '',
            'date_from' => $_GET['date_from'] ?? '',
            'date_to' => $_GET['date_to'] ?? ''
        ];
        
        $items = [];
        if (!empty($query) || !empty(array_filter($filters))) {
            $items = $itemModel->search($query, $filters);
        }
        
        $categories = $categoryModel->findAll();
        
        $this->render('items/search', [
            'items' => $items,
            'categories' => $categories,
            'query' => $query,
            'filters' => $filters
        ]);
    }
    
    public function reportLost() {
        $this->requireAuth();
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $data = [
                    'User_ID' => $_SESSION['user_id'],
                    'Item_Name' => $this->sanitizeInput($_POST['item_name']),
                    'Item_Type' => 'lost',
                    'Category_ID' => (int)$_POST['category_id'],
                    'Location' => $this->sanitizeInput($_POST['location']),
                    'Description' => $this->sanitizeInput($_POST['description']),
                    'Color' => $this->sanitizeInput($_POST['color']),
                    'Brand' => $this->sanitizeInput($_POST['brand']),
                    'Distinguishing_Features' => $this->sanitizeInput($_POST['distinguishing_features']),
                    'Approximate_Value' => $this->sanitizeInput($_POST['approximate_value']),
                    'Date_Lost' => $_POST['date_lost'],
                    'Latitude' => !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null,
                    'Longitude' => !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null
                ];
                
                // Handle file upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = $this->handleFileUpload($_FILES['image']);
                    if ($uploadResult['success']) {
                        $data['Image_URL'] = $uploadResult['filename'];
                    } else {
                        $error = $uploadResult['error'];
                    }
                }
                
                if (empty($error)) {
                    $itemModel = new Item();
                    $itemId = $itemModel->create($data);
                    
                    if ($itemId) {
                        // Send notifications
                        $notificationModel = new Notification();
                        $notificationModel->sendToAllUsers(
                            $_SESSION['user_id'],
                            $itemId,
                            $data['Item_Name'],
                            'lost',
                            $data['Location']
                        );
                        
                        $success = "Lost item reported successfully! It will be reviewed by admin before being published.";
                    } else {
                        $error = "Failed to report item. Please try again.";
                    }
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->findAll();
        
        $this->render('items/report_lost', [
            'error' => $error,
            'success' => $success,
            'categories' => $categories,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }
    
    public function reportFound() {
        $this->requireAuth();
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $data = [
                    'User_ID' => $_SESSION['user_id'],
                    'Item_Name' => $this->sanitizeInput($_POST['item_name']),
                    'Item_Type' => 'found',
                    'Category_ID' => (int)$_POST['category_id'],
                    'Location' => $this->sanitizeInput($_POST['location']),
                    'Description' => $this->sanitizeInput($_POST['description']),
                    'Color' => $this->sanitizeInput($_POST['color']),
                    'Brand' => $this->sanitizeInput($_POST['brand']),
                    'Distinguishing_Features' => $this->sanitizeInput($_POST['distinguishing_features']),
                    'Approximate_Value' => $this->sanitizeInput($_POST['approximate_value']),
                    'Date_Lost_Found' => $_POST['date_found'],
                    'Latitude' => !empty($_POST['latitude']) ? (float)$_POST['latitude'] : null,
                    'Longitude' => !empty($_POST['longitude']) ? (float)$_POST['longitude'] : null
                ];
                
                // Handle file upload
                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploadResult = $this->handleFileUpload($_FILES['image']);
                    if ($uploadResult['success']) {
                        $data['Image_URL'] = $uploadResult['filename'];
                    } else {
                        $error = $uploadResult['error'];
                    }
                }
                
                if (empty($error)) {
                    $itemModel = new Item();
                    $itemId = $itemModel->create($data);
                    
                    if ($itemId) {
                        // Send notifications
                        $notificationModel = new Notification();
                        $notificationModel->sendToAllUsers(
                            $_SESSION['user_id'],
                            $itemId,
                            $data['Item_Name'],
                            'found',
                            $data['Location']
                        );
                        
                        $success = "Found item reported successfully! It will be reviewed by admin before being published.";
                    } else {
                        $error = "Failed to report item. Please try again.";
                    }
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->findAll();
        
        $this->render('items/report_found', [
            'error' => $error,
            'success' => $success,
            'categories' => $categories,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }
    
    public function myItems() {
        $this->requireAuth();
        
        $itemModel = new Item();
        $items = $itemModel->findByUser($_SESSION['user_id']);
        
        $this->render('items/my_items', [
            'items' => $items
        ]);
    }
    
    public function edit($id) {
        $this->requireAuth();
        
        $itemModel = new Item();
        $item = $itemModel->find($id);
        
        if (!$item || $item['User_ID'] !== $_SESSION['user_id']) {
            $this->render('error', ['message' => 'Item not found or access denied']);
            return;
        }
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->validateCSRF();
                
                $data = [
                    'Item_Name' => $this->sanitizeInput($_POST['item_name']),
                    'Category_ID' => (int)$_POST['category_id'],
                    'Location' => $this->sanitizeInput($_POST['location']),
                    'Description' => $this->sanitizeInput($_POST['description']),
                    'Color' => $this->sanitizeInput($_POST['color']),
                    'Brand' => $this->sanitizeInput($_POST['brand']),
                    'Distinguishing_Features' => $this->sanitizeInput($_POST['distinguishing_features']),
                    'Approximate_Value' => $this->sanitizeInput($_POST['approximate_value'])
                ];
                
                if ($item['Item_Type'] === 'lost') {
                    $data['Date_Lost'] = $_POST['date_lost'];
                } else {
                    $data['Date_Lost_Found'] = $_POST['date_found'];
                }
                
                if ($itemModel->update($id, $data)) {
                    $success = "Item updated successfully!";
                } else {
                    $error = "Failed to update item. Please try again.";
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $categoryModel = new Category();
        $categories = $categoryModel->findAll();
        
        $this->render('items/edit', [
            'item' => $item,
            'categories' => $categories,
            'error' => $error,
            'success' => $success,
            'csrf_token' => $this->getCSRFToken()
        ]);
    }
    
    public function delete($id) {
        $this->requireAuth();
        
        $itemModel = new Item();
        $item = $itemModel->find($id);
        
        if (!$item || $item['User_ID'] !== $_SESSION['user_id']) {
            $this->render('error', ['message' => 'Item not found or access denied']);
            return;
        }
        
        if ($itemModel->delete($id)) {
            $this->redirect('/my_items.php');
        } else {
            $this->render('error', ['message' => 'Failed to delete item']);
        }
    }
    
    private function handleFileUpload($file) {
        $uploadDir = __DIR__ . '/../uploads/';
        $maxSize = $this->app->get('max_file_size');
        $allowedTypes = $this->app->get('allowed_file_types');
        
        if ($file['size'] > $maxSize) {
            return ['success' => false, 'error' => 'File size too large'];
        }
        
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($fileExtension, $allowedTypes)) {
            return ['success' => false, 'error' => 'Invalid file type'];
        }
        
        $filename = uniqid() . '_' . time() . '.' . $fileExtension;
        $filepath = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename];
        } else {
            return ['success' => false, 'error' => 'Failed to upload file'];
        }
    }
}
