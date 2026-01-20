<?php
/**
 * Router Class
 * Handles URL routing and request dispatching
 */

class Router {
    private $routes = [];
    private $middlewares = [];
    
    /**
     * Add GET route
     */
    public function get($path, $controller, $action, $middleware = null) {
        $this->addRoute('GET', $path, $controller, $action, $middleware);
    }
    
    /**
     * Add POST route
     */
    public function post($path, $controller, $action, $middleware = null) {
        $this->addRoute('POST', $path, $controller, $action, $middleware);
    }
    
    /**
     * Add route
     */
    private function addRoute($method, $path, $controller, $action, $middleware) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
            'middleware' => $middleware
        ];
    }
    
    /**
     * Dispatch request
     */
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];
        
        // Remove query string and base path
        $requestUri = strtok($requestUri, '?');
        $requestUri = str_replace('/PCMS/public', '', $requestUri);
        $requestUri = $requestUri === '' ? '/' : $requestUri;
        
        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $this->matchPath($route['path'], $requestUri)) {
                // Apply middleware if exists
                if ($route['middleware']) {
                    $middlewarePath = __DIR__ . '/../middleware/' . $route['middleware'] . '.php';
                    if (file_exists($middlewarePath)) {
                        require_once $middlewarePath;
                        $middlewareClass = $route['middleware'];
                        $middlewareInstance = new $middlewareClass();
                        if (!$middlewareInstance->handle()) {
                            return;
                        }
                    }
                }
                
                // Load and execute controller
                $controllerPath = __DIR__ . '/../controllers/' . $route['controller'] . '.php';
                if (file_exists($controllerPath)) {
                    require_once $controllerPath;
                    $controller = new $route['controller']();
                    $action = $route['action'];
                    $controller->$action();
                    return;
                }
            }
        }
        
        // 404 Not Found
        $this->notFound();
    }
    
    /**
     * Match path pattern
     */
    private function matchPath($pattern, $uri) {
        // Convert pattern to regex
        $pattern = preg_replace('/\{[a-zA-Z0-9_]+\}/', '([a-zA-Z0-9_-]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';
        
        return preg_match($pattern, $uri);
    }
    
    /**
     * 404 Not Found handler
     */
    private function notFound() {
        http_response_code(404);
        echo '<h1>404 - Page Not Found</h1>';
        exit;
    }
}
