<?php

function index(): void
{
    require '../database/connection.php';
    $pdo = get_PDO();

    $stmt = $pdo->prepare("SELECT * FROM provider_countries");
    $stmt->execute();
    $countries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    require '../pages/provider-countries.php';
}