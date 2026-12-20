<?php

function getRequestData(): array
{
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function isPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function isGet()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

function json_response(array $data, int $status = 200): never
{
    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data, JSON_UNESCAPED_UNICODE);

    exit;
}
