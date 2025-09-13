<?php

class App {
    private static $instance = null;
    private $config = [];
    
    private function __construct() {
        $this->loadConfig();
        $this->initSession();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function loadConfig() {
        $this->config = [
            'app_name' => 'BRAC University Lost & Found',
            'app_version' => '1.0.0',
            'environment' => 'development', // or 'production'
            'base_url' => 'http://localhost/lostfound',
            'upload_path' => 'uploads/',
            'max_file_size' => 5 * 1024 * 1024, // 5MB
            'allowed_file_types' => ['jpg', 'jpeg', 'png', 'gif'],
            'session_lifetime' => 3600, // 1 hour
            'csrf_token_name' => 'csrf_token',
            'login_attempts_limit' => 5,
            'login_attempts_timeout' => 900 // 15 minutes
        ];
    }
    
    private function initSession() {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', 1);
            ini_set('session.use_only_cookies', 1);
            
            $is_https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            ini_set('session.cookie_secure', $is_https ? '1' : '0');
            ini_set('session.cookie_samesite', 'Strict');
            
            session_start();
        }
    }
    
    public function get($key, $default = null) {
        return $this->config[$key] ?? $default;
    }
    
    public function set($key, $value) {
        $this->config[$key] = $value;
    }
    
    public function generateCSRFToken() {
        if (empty($_SESSION[$this->get('csrf_token_name')])) {
            $_SESSION[$this->get('csrf_token_name')] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$this->get('csrf_token_name')];
    }
    
    public function validateCSRFToken($token) {
        return isset($_SESSION[$this->get('csrf_token_name')]) && 
               hash_equals($_SESSION[$this->get('csrf_token_name')], $token);
    }
    
    public function isProduction() {
        return $this->get('environment') === 'production';
    }
    
    public function getBaseUrl() {
        return $this->get('base_url');
    }
    
    public function redirect($url) {
        header("Location: " . $this->getBaseUrl() . "/" . ltrim($url, '/'));
        exit();
    }
}
