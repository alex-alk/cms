<?php

if (isPost()) {

    require '../database/connection.php';

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    // $confirm = $_POST['confirm_password'] ?? '';

    if (
        $email === '' || $password === '' // || $confirm === ''
    ) {
        $error = "Completează toate câmpurile";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalid";
    }
    // elseif ($password !== $confirm) {
    //     $error = "Parolele nu coincid";
    // } 
    else {

        // verifică dacă emailul există deja
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Există deja un cont cu acest email";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("
                INSERT INTO users (email, password)
                VALUES (?, ?)
            ");

            $stmt->execute([$email, $hash]);

            // login automat după înregistrare
            $userId = $pdo->lastInsertId();

            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            login_user($user);

            header("Location: /dashboard");
            exit;
        }
    }
}

require '../pages/register.php';
