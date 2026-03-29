<?php

require '../database/connection.php';

$sql = 'CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            email varchar(100) NOT NULL UNIQUE,
            password varchar(255) NOT NULL,
            created_at TIMESTAMP,
            PRIMARY KEY (id)
        )';
$result = $pdo->exec($sql);

require '../pages/migrate.php';
