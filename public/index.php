<?php
session_start();

require '../helpers/auth.php';
require '../helpers/csrf.php';
require '../helpers/utils.php';

$isPost = isPost();

if ($isPost) {

    $requestData = getRequestData();
    if (!csrf_check($requestData['csrf'] ?? '')) {
        http_response_code(403);
        die("CSRF token invalid");
    }

    // if (!csrf_check($_POST['csrf'] ?? '')) {
    //     die("CSRF token invalid");
    // }
}

$route = $_GET['route'] ?? 'home';

if ($isPost) {
    $protectedRoutes = [
        'import-geography' => ['../controllers/import-geography-controller.php','import'],
        'import-departures' => ['../controllers/import-departures-controller.php', 'import'],
        'import-hotels' => ['../controllers/import-hotels-controller.php','import'],
    ];
} else {
    $protectedRoutes = [
        'offer-search' => ['../controllers/offer-search-controller.php', 'offer_search'],
        'home' => ['../controllers/dashboard-controller.php', 'index'],
        'dashboard' => ['../controllers/dashboard-controller.php', 'index'],
        'master-countries' => ['../controllers/master-countries-controller.php', 'index'],
        'countries-catalog' => '../controllers/catalog-countries-controller.php',
        'hotels-import' => ['../controllers/hotels-import-controller.php', 'index'],
        'to-download-hotels' => ['../controllers/to-controller.php', 'download_hotels'],
        'to-download-geography' => ['../controllers/to-controller.php','download_geography'],
        'import-geography' => ['../controllers/import-geography-controller.php','index'],
        'import-departures' => ['../controllers/import-departures-controller.php', 'index'],
        'countries-mapping' => ['../controllers/countries-mapping-controller.php','index'],
        'provider-countries' => ['../controllers/provider-countries-controller.php','index'],
        'provider-countries-data' => ['../controllers/provider-countries-controller.php', 'provider_countries_data'],
        'import-hotels' => ['../controllers/import-hotels-controller.php','index'],
    ];
}

$freeRoutes = [
    'logout' => '../controllers/logout-controller.php',
    'offer-stream' => '../controllers/offer-stream-controller.php',
    'client-offers' => '../controllers/client-offers-controller.php',
    'migrate' => '../controllers/migrate-controller.php',
    'login' => '../controllers/login-controller.php',
    'register' => '../controllers/register-controller.php',
];

// Protected routes
if (isset($protectedRoutes[$route])) {
    require_auth();

    require $protectedRoutes[$route][0];
    $protectedRoutes[$route][1]();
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
//         header("Location: /login");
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
