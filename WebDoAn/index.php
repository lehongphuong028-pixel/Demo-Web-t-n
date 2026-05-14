<?php
session_start();
$url = $_GET['url'] ?? '';
$url = rtrim($url, '/');
$url = filter_var($url, FILTER_SANITIZE_URL);
$url = explode('/', $url);

// 1. Xác định tên Controller
$controllerInput = (isset($url[0]) && $url[0] != '') ? $url[0] : 'default';
$controllerName = ucfirst($controllerInput) . 'Controller';

// 2. Xác định Action
$action = (isset($url[1]) && $url[1] != '') ? $url[1] : 'index';

// 3. Đường dẫn file
$controllerPath = 'app/controllers/' . $controllerName . '.php';

// 4. Kiểm tra sự tồn tại của file
if (!file_exists($controllerPath)) {

    die('Controller not found: ' . $controllerName);
}

require_once $controllerPath;

// 5. Kiểm tra Class có tồn tại trong file đó không
if (!class_exists($controllerName)) {
    die("Lỗi: File tồn tại nhưng class $controllerName chưa được định nghĩa!");
}

$controller = new $controllerName();

// 6. Kiểm tra Action (Method)
if (!method_exists($controller, $action)) {
    die("Action '$action' không tồn tại trong $controllerName");
}

// Gọi action
call_user_func_array([$controller, $action], array_slice($url, 2));