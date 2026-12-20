<?php

function index(): void
{
    require '../database/connection.php';

    $stmt = $pdo->prepare("SELECT * FROM staging_provider_geography WHERE type='country'");
    $stmt->execute();
    $staging_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require '../pages/countries-mapping.php';
}