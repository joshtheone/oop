<?php
include './database/connection.php';
include './App/helpers.php';
include './App/Controllers/controllers.php';

$action = '';
$request_type = $_SERVER['REQUEST_METHOD'];

if (!empty($_GET['action'])) {
    $action = $_GET['action'];
}

if ($request_type == 'GET') {
    switch ($action) {
        case 'login':
            views(path: 'auth/login', layout: 'auth');
            break;
        case 'register':
            views('auth/register', 'auth');
            break;
        default:
            if (!empty($action)) {
                views('errors/404');
                exit;
            }
            views('home');
            exit;
    }
} else {
    switch ($action) {
        case 'register':
            registerUser();
            break;
        case 'logout':
            logout();
            break;
        default:
            echo '404';
            exit;
    }
}
