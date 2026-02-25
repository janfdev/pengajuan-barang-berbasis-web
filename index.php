<?php
session_start();

// Define Base URL - Auto-detect
if (!defined('BASE_URL')) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $script = $_SERVER['SCRIPT_NAME'];
    $path = dirname($script);
    $baseUrl = $protocol . '://' . $host . $path . '/';
    define('BASE_URL', $baseUrl);
}

// Autoload Controllers and Models simple implementation
spl_autoload_register(function ($class_name) {
    if (file_exists('controllers/' . $class_name . '.php')) {
        require_once 'controllers/' . $class_name . '.php';
    } elseif (file_exists('models/' . $class_name . '.php')) {
        require_once 'models/' . $class_name . '.php';
    } elseif (file_exists('config/' . $class_name . '.php')) {
        require_once 'config/' . $class_name . '.php';
    }
});

require_once 'config/database.php';

// Simple Router
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'dashboard';
$url = explode('/', $url);

$controllerName = 'AuthController'; // Default controller
$methodName = 'login'; // Default method

// Check if user is logged in
if (isset($_SESSION['user_id'])) {
    // Logged in routes defaults
    if (empty($url[0]) || $url[0] == 'dashboard') {
        $controllerName = 'DashboardController';
        $methodName = 'index';
    } else {
        // Convert dash-case to PascalCase for Controller (e.g., barang-masuk -> BarangMasukController)
        $controllerName = str_replace(' ', '', ucwords(str_replace('-', ' ', $url[0]))) . 'Controller';
        
        $methodName = isset($url[1]) ? $url[1] : 'index';
        // Convert dash-case method to camelCase (e.g., mark-all-as-read -> markAllAsRead)
        if (strpos($methodName, '-') !== false) {
            $methodName = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $methodName))));
        }
    }
} else {
    // Not logged in - force login unless it's the auth action
    if ($url[0] == 'auth' && isset($url[1])) {
        $controllerName = 'AuthController';
        $methodName = $url[1];
    } else {
        $controllerName = 'AuthController';
        $methodName = 'login';
    }
}

// Execute Controller
if (file_exists('controllers/' . $controllerName . '.php')) {
    $controller = new $controllerName();
    if (method_exists($controller, $methodName)) {
        // Pass parameters if any
        $params = array_slice($url, 2);
        call_user_func_array([$controller, $methodName], $params);
    } else {
        echo "404 - Method not found: " . $methodName;
    }
} else {
    echo "404 - Controller not found: " . $controllerName;
}
?>