<?php
session_start();

require '../helpers/auth.php';
require '../helpers/csrf.php';
require '../helpers/utils.php';

if (isPost()) {

    $requestData = json_decode(file_get_contents('php://input'), true) ?? [];
    if (!csrf_check($requestData['csrf'] ?? '')) {
        http_response_code(403);
        die("CSRF token invalid");
    }

    // if (!csrf_check($_POST['csrf'] ?? '')) {
    //     die("CSRF token invalid");
    // }
}

$route = $_GET['route'] ?? 'home';

$protectedRoutes = [
    'dashboard' => '../controllers/dashboard-controller.php',
    'countries-catalog' => '../controllers/catalog-countries-controller.php',
    'hotels-import' => '../controllers/hotels-import-controller.php',
    'to' => '../controllers/to-controller.php'
];

$freeRoutes = [
    'migrate' => '../controllers/migrate-controller.php',
    'login' => '../controllers/login-controller.php',
    'register' => '../controllers/register-controller.php',
];

// Protected routes
if (isset($protectedRoutes[$route])) {
    require_auth();

    require $protectedRoutes[$route];
    exit;
}

// Free routes
if (isset($freeRoutes[$route])) {
    require $freeRoutes[$route];
    exit;
}

require '../404.php';




// switch ($route) {

//     case 'migrate':
//         require '../controllers/migrate-controller.php';
//         break;

//     case 'login':
//         require '../controllers/login-controller.php';
//         break;

//     case 'register':
//         require '../controllers/register-controller.php';
//         break;

//     case 'logout':
//         logout_user();
//         header("Location: ?route=login");
//         exit;

//     case 'dashboard':
//         require_auth();
//         require '../controllers/dashboard-controller.php';
//         break;

//     case 'countries-catalog':
//         require_auth();
//         require '../controllers/catalog-countries-controller.php';
//         break;

//     case 'hotels-import':
//         require_auth();
//         require '../controllers/hotels-import-controller.php';
//         break;

//     default:
//         require '../404.php';
// }
