<?php
session_start();

require '../helpers/auth.php';
require '../helpers/csrf.php';
require '../helpers/utils.php';

if (isPost()) {
    if (!csrf_check($_POST['csrf'] ?? '')) {
        die("CSRF token invalid");
    }
}

$route = $_GET['route'] ?? 'home';

switch ($route) {

    case 'migrate':
        require '../controllers/migrate-controller.php';
        break;

    case 'login':
        require '../controllers/login-controller.php';
        break;

    case 'register':
        require '../controllers/register-controller.php';
        break;

    case 'logout':
        logout_user();
        header("Location: ?route=login");
        exit;

    case 'dashboard':
        require_auth();
        require '../controllers/dashboard-controller.php';
        break;

    case 'countries-catalog':
        require_auth();
        require '../controllers/catalog-countries-controller.php';
        break;

    default:
        require '../404.php';
}
