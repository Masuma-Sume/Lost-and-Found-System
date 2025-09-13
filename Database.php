<?php

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        $this->connect();
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function connect() {
        // Load database credentials
        $db_config = require_once __DIR__ . '/../db_config.php';
        
        try {
            $this->connection = new mysqli(
                $db_config['host'],
                $db_config['user'],
                $db_config['pass'],
                $db_config['name']
            );
            
            if ($this->connection->connect_error) {
                throw new Exception("Connection failed: " . $this->connection->connect_error);
            }
            
            $this->connection->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            error_log("Database connection error: " . $e->getMessage());
            die("Sorry, there was a problem connecting to the database. Please try again later.");
        }
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    public function executeQuery($sql, $params = [], $types = '') {
        try {
            $stmt = $this->connection->prepare($sql);
            if (!$stmt) {
                throw new Exception("Query preparation failed: " . $this->connection->error);
            }
            
            if (!empty($params)) {
                if (empty($types)) {
                    $types = str_repeat('s', count($params));
                }
                
                if (strlen($types) !== count($params)) {
                    throw new Exception("Number of parameters does not match types");
                }
                
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            return $stmt;
        } catch (Exception $e) {
            error_log("Query execution error: " . $e->getMessage());
            throw new Exception("Database query failed. Please try again later.");
        }
    }
    
    public function fetchAll($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    public function fetchOne($stmt) {
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
