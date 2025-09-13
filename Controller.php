<?php

abstract class Controller {
    protected $app;
    protected $db;
    
    public function __construct() {
        $this->app = App::getInstance();
        $this->db = Database::getInstance();
    }
    
    protected function render($view, $data = []) {
        extract($data);
        
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new Exception("View file not found: {$view}");
        }
        
        include $viewFile;
    }
    
    protected function redirect($url) {
        $this->app->redirect($url);
    }
    
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit();
    }
    
    protected function validateCSRF() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST[$this->app->get('csrf_token_name')] ?? '';
            if (!$this->app->validateCSRFToken($token)) {
                throw new Exception("Invalid CSRF token");
            }
        }
    }
    
    protected function requireAuth() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login.php');
        }
    }
    
    protected function requireAdmin() {
        $this->requireAuth();
        if (($_SESSION['role'] ?? '') !== 'admin') {
            $this->redirect('/home.php');
        }
    }
    
    protected function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitizeInput'], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
    }
    
    protected function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) && 
               preg_match("/^[a-z]+@bracu\.ac\.bd$/", $email);
    }
    
    protected function validatePassword($password) {
        return strlen($password) >= 6;
    }
    
    protected function handleException($e) {
        error_log("Controller error: " . $e->getMessage());
        
        if ($this->app->isProduction()) {
            $this->render('error', ['message' => 'An error occurred. Please try again later.']);
        } else {
            $this->render('error', ['message' => $e->getMessage()]);
        }
    }
    
    protected function getCSRFToken() {
        return $this->app->generateCSRFToken();
    }
    
    protected function getCurrentUser() {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        
        $userModel = new User();
        return $userModel->find($_SESSION['user_id']);
    }
    
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    protected function isAdmin() {
        return $this->isLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
    }
}
