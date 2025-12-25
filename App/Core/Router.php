<?php
/**
 * Router Class
 * Menangani routing aplikasi
 */

class Router
{
    private static $routes = [];
    private static $params = [];
    
    /**
     * Add route
     * @param string $method HTTP method (GET, POST, etc)
     * @param string $path URL path
     * @param string|callable $handler Controller@method atau callback
     */
    public static function add($method, $path, $handler)
    {
        self::$routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler
        ];
    }
    
    /**
     * Add GET route
     * @param string $path URL path
     * @param string|callable $handler Controller@method atau callback
     */
    public static function get($path, $handler)
    {
        self::add('GET', $path, $handler);
    }
    
    /**
     * Add POST route
     * @param string $path URL path
     * @param string|callable $handler Controller@method atau callback
     */
    public static function post($path, $handler)
    {
        self::add('POST', $path, $handler);
    }
    
    /**
     * Add PUT route
     * @param string $path URL path
     * @param string|callable $handler Controller@method atau callback
     */
    public static function put($path, $handler)
    {
        self::add('PUT', $path, $handler);
    }
    
    /**
     * Add DELETE route
     * @param string $path URL path
     * @param string|callable $handler Controller@method atau callback
     */
    public static function delete($path, $handler)
    {
        self::add('DELETE', $path, $handler);
    }
    
    /**
     * Match route dengan URL
     * @param string $method HTTP method
     * @param string $url URL yang diminta
     * @return bool
     */
    public static function match($method, $url)
    {
        foreach (self::$routes as $route) {
            if ($route['method'] !== strtoupper($method)) {
                continue;
            }
            
            // Convert route path ke regex pattern
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([a-zA-Z0-9_-]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';
            
            if (preg_match($pattern, $url, $matches)) {
                // Extract parameters
                array_shift($matches);
                self::$params = $matches;
                return $route['handler'];
            }
        }
        
        return false;
    }
    
    /**
     * Get route parameters
     * @return array
     */
    public static function getParams()
    {
        return self::$params;
    }
    
    /**
     * Dispatch route
     * @param string $method HTTP method
     * @param string $url URL yang diminta
     */
    public static function dispatch($method, $url)
    {
        $handler = self::match($method, $url);
        
        if ($handler === false) {
            http_response_code(404);
            die("Route tidak ditemukan");
        }
        
        // Jika handler adalah callback
        if (is_callable($handler)) {
            call_user_func_array($handler, self::$params);
            return;
        }
        
        // Jika handler adalah string (Controller@method)
        if (is_string($handler) && strpos($handler, '@') !== false) {
            list($controller, $method) = explode('@', $handler);
            $controllerName = ucfirst($controller) . 'Controller';
            $controllerFile = APP . DS . 'Controllers' . DS . $controllerName . '.php';
            
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                
                if (class_exists($controllerName)) {
                    $controllerInstance = new $controllerName();
                    
                    if (method_exists($controllerInstance, $method)) {
                        call_user_func_array([$controllerInstance, $method], self::$params);
                        return;
                    }
                }
            }
        }
        
        http_response_code(404);
        die("Handler tidak valid");
    }
    
    /**
     * Get semua routes
     * @return array
     */
    public static function getRoutes()
    {
        return self::$routes;
    }
}

