<?php
require 'database/connection.php';
$pdo = get_PDO();

$sql = 'CREATE TABLE IF NOT EXISTS catalog_countries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cc CHAR(2) NOT NULL,
        name VARCHAR(255) NOT NULL,
        name_ro VARCHAR(255) DEFAULT NULL,
        UNIQUE KEY unique_cc (cc)
    )';
$pdo->exec($sql);
