<?php

class Router {
    private $routes = [];
    private $app;
    
    public function __construct() {
        $this->app = App::getInstance();
    }
    
    public function addRoute($method, $path, $controller, $action) {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }
    
    public function get($path, $controller, $action) {
        $this->addRoute('GET', $path, $controller, $action);
    }
    
    public function post($path, $controller, $action) {
        $this->addRoute('POST', $path, $controller, $action);
    }
    
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = str_replace($this->app->getBaseUrl(), '', $path);
        $path = '/' . ltrim($path, '/');
        
        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $path)) {
                $this->executeRoute($route, $path);
                return;
            }
        }
        
        // No route found
        $this->handle404();
    }
    
    private function matchRoute($route, $method, $path) {
        if ($route['method'] !== $method) {
            return false;
        }
        
        // Convert route path to regex
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route['path']);
        $pattern = '#^' . $pattern . '$#';
        
        return preg_match($pattern, $path);
    }
    
    private function executeRoute($route, $path) {
        // Extract parameters from path
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $route['path']);
        $pattern = '#^' . $pattern . '$#';
        
        preg_match($pattern, $path, $matches);
        array_shift($matches); // Remove full match
        
        // Get parameter names
        preg_match_all('/\{([^}]+)\}/', $route['path'], $paramNames);
        $paramNames = $paramNames[1];
        
        // Create parameters array
        $params = [];
        foreach ($paramNames as $index => $name) {
            $params[$name] = $matches[$index] ?? null;
        }
        
        // Instantiate controller and call action
        $controllerClass = $route['controller'] . 'Controller';
        $action = $route['action'];
        
        if (!class_exists($controllerClass)) {
            throw new Exception("Controller class not found: {$controllerClass}");
        }
        
        $controller = new $controllerClass();
        
        if (!method_exists($controller, $action)) {
            throw new Exception("Action method not found: {$action} in {$controllerClass}");
        }
        
        call_user_func_array([$controller, $action], $params);
    }
    
    private function handle404() {
        http_response_code(404);
        include __DIR__ . '/../views/error.php';
    }
    
    public function setupRoutes() {
        // Authentication routes
        $this->get('/', 'Home', 'index');
        $this->get('/login', 'Auth', 'login');
        $this->post('/login', 'Auth', 'login');
        $this->get('/register', 'Auth', 'register');
        $this->post('/register', 'Auth', 'register');
        $this->get('/logout', 'Auth', 'logout');
        $this->get('/forgot-password', 'Auth', 'forgotPassword');
        $this->post('/forgot-password', 'Auth', 'forgotPassword');
        
        // Item routes
        $this->get('/items', 'Item', 'index');
        $this->get('/items/{id}', 'Item', 'view');
        $this->get('/search', 'Item', 'search');
        $this->get('/report-lost', 'Item', 'reportLost');
        $this->post('/report-lost', 'Item', 'reportLost');
        $this->get('/report-found', 'Item', 'reportFound');
        $this->post('/report-found', 'Item', 'reportFound');
        $this->get('/my-items', 'Item', 'myItems');
        $this->get('/edit-item/{id}', 'Item', 'edit');
        $this->post('/edit-item/{id}', 'Item', 'edit');
        $this->get('/delete-item/{id}', 'Item', 'delete');
        
        // Admin routes
        $this->get('/admin', 'Admin', 'index');
        $this->get('/admin/users', 'Admin', 'users');
        $this->get('/admin/items', 'Admin', 'items');
        $this->get('/admin/claims', 'Admin', 'claims');
        $this->post('/admin/approve-item/{id}', 'Admin', 'approveItem');
        $this->post('/admin/reject-item/{id}', 'Admin', 'rejectItem');
        $this->post('/admin/approve-claim/{id}', 'Admin', 'approveClaim');
        $this->post('/admin/reject-claim/{id}', 'Admin', 'rejectClaim');
    }
}
