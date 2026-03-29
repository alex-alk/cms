<?php

require '../database/connection.php';

$stmt = $pdo->prepare("SELECT * FROM catalog_countries");
$stmt->execute();
$countries = $stmt->fetchAll(PDO::FETCH_ASSOC);

require '../pages/catalog-countries.php';
