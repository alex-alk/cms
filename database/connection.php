<?php

$pdo = new PDO(
    "mysql:host=localhost;dbname=cms-proced;charset=utf8",
    "root",
    "",
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
);
