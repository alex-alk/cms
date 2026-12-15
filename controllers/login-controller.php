<?php

if (isPost()) {
    require __DIR__ . '/../database/connection.php';

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Completează toate câmpurile";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user['password'])) {
            $error = "Email sau parolă greșită";
        } else {
            login_user($user);
            header("Location: /dashboard");
            exit;
        }
    }
}

require __DIR__ . '/../pages/login.php';
