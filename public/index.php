<?php
declare(strict_types=1);
// Simple front controller for TechFlow (public/index.php)
// - Routes empty URL to app/views/front/index.php
// - Attempts to load Controller (app/Controllers/<Name>Controller.php) and call action
// - Falls back to view files under app/views/front/ or app/views/back/

// Basic path constants
define('PUBLIC_ROOT', __DIR__);
define('APP_ROOT', dirname(__DIR__));
define('VIEWS_PATH', APP_ROOT . '/app/views');

// Read requested path
$url = isset($_GET['url']) ? (string)$_GET['url'] : '';
$url = trim($url, "\/ \t\n\r\0\x0B");

// Basic sanitation
if ($url !== '' && strpos($url, '..') !== false) {
    http_response_code(400);
    echo 'Bad request';
    exit;
}

// Default: front index
if ($url === '') {
    $indexView = VIEWS_PATH . '/front/index.php';
    if (is_readable($indexView)) {
        require $indexView;
        exit;
    }
    http_response_code(500);
    echo 'Front index not found';
    exit;
}

// Try controller-based routing: /resource/action/param1/param2
$parts = explode('/', $url);
$controller = array_shift($parts);
$action = array_shift($parts) ?: 'index';
$controllerFile = APP_ROOT . '/app/Controllers/' . ucfirst($controller) . 'Controller.php';
if (is_readable($controllerFile)) {
    require_once $controllerFile;
    $class = ucfirst($controller) . 'Controller';
    if (class_exists($class)) {
        $obj = new $class();
        if (method_exists($obj, $action)) {
            // call action and echo result if returned
            $result = call_user_func_array([$obj, $action], $parts);
            if (is_string($result)) echo $result;
            exit;
        }
    }
}

// Try view files in front/ and back/
$frontView = VIEWS_PATH . '/front/' . $url . '.php';
$backView = VIEWS_PATH . '/back/' . $url . '.php';
if (is_readable($frontView)) { require $frontView; exit; }
if (is_readable($backView)) { require $backView; exit; }

// Not found
http_response_code(404);
echo '404 Not Found';
