<?php
// Funcții procedural auth

function is_logged_in()
{
    return isset($_SESSION['user']);
}

function require_auth()
{
    if (!is_logged_in()) {
        header("Location: ?route=login");
        exit;
    }
}

function login_user($user)
{
    $_SESSION['user'] = [
        'id' => $user['id'],
        'email' => $user['email']
    ];
}

function logout_user()
{
    session_destroy();
}
