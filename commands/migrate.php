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

$sql = 'CREATE TABLE IF NOT EXISTS provider_departures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    provider VARCHAR(50) NOT NULL,
    external_id VARCHAR(100) NOT NULL,
    departure_city VARCHAR(255) NOT NULL,
    arrival_city VARCHAR(255) NOT NULL,
    departure_date DATE NOT NULL,
    nights SMALLINT UNSIGNED NOT NULL,
    UNIQUE KEY unique_provider_departure (provider, external_id),
    INDEX idx_departure_search (arrival_city, departure_city, departure_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4';
$pdo->exec($sql);
