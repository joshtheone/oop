<?php
// Route.php
class Route {
    private static $routes = [];

    // Register GET route
    public static function get($path, $callback) {
        self::$routes['GET'][$path] = $callback;
    }

    // Register POST route
    public static function post($path, $callback) {
        self::$routes['POST'][$path] = $callback;
    }

    // Dispatch request
    public static function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $callback = self::$routes[$method][$uri] ?? null;

        if ($callback) {
            if (is_callable($callback)) {
                call_user_func($callback);
            } elseif (is_string($callback)) {
                include $callback;
            }
        } else {
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }
}
