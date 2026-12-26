<?php

function index(): void
{
    require_once __DIR__ . '/../database/connection.php';

    $search = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $countries = [];
    $loadError = false;

    try {
        $pdo = get_PDO();
        $sql = 'SELECT id, name, iso2 FROM master_countries';
        $params = [];

        if ($search !== '') {
            $sql .= ' WHERE name LIKE :name OR iso2 LIKE :iso2';
            $params = ['name' => '%' . $search . '%', 'iso2' => '%' . $search . '%'];
        }

        $sql .= ' ORDER BY name, id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $countries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $loadError = true;
    }

    require __DIR__ . '/../pages/master-countries.php';
}
