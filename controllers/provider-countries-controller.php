<?php

function index(): void
{
    require __DIR__ . '/../pages/provider-countries.php';
}

function provider_countries_data(): void
{
    require_once __DIR__ . '/../database/connection.php';

    // force minimum limit if parameter is missing
    $page_size_request = filter_var($_GET['page_size'] ?? 2, FILTER_VALIDATE_INT);
    $page_size = in_array($page_size_request, [2, 10, 25, 50, 100], true) ? $page_size_request : 2;

    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 1;

    $search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';

    try {
        $pdo = get_PDO();
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE p.name LIKE :name OR p.iso2 LIKE :iso2 OR CAST(p.provider_id AS CHAR) LIKE :provider';
            $pattern = '%' . $search . '%';
            $params = ['name' => $pattern, 'iso2' => $pattern, 'provider' => $pattern];
        }

        $count = $pdo->prepare('SELECT COUNT(*) FROM provider_countries p' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $pageCount = max(1, (int) ceil($total / $page_size));
        $page = min($page, $pageCount);
        $offset = ($page - 1) * $page_size;

        $stmt = $pdo->prepare('
            SELECT p.provider_id, p.name, p.iso2, m.name AS master_country_name
            FROM provider_countries p
            LEFT JOIN master_countries m ON m.id = p.master_country_id' . $where . '
            ORDER BY p.provider_id, p.name, p.id
            LIMIT :limit OFFSET :offset
        ');
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $page_size, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $countries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        json_response(['message' => 'Țările nu au putut fi încărcate.'], 500);
    }

    json_response([
        'countries' => $countries,
        'total' => $total,
        'page' => $page,
        'page_size' => $page_size,
        'page_count' => $pageCount
    ]);
}
