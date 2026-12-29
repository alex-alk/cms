<?php

function index(): void
{
    require __DIR__ . '/../pages/provider-countries.php';
}

function provider_countries_data(): void
{
    require_once __DIR__ . '/../database/connection.php';

    $pageSize = 2;
    $page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1]
    ]) ?: 1;
    $search = is_string($_GET['search'] ?? null) ? trim($_GET['search']) : '';

    try {
        $pdo = get_PDO();
        $where = '';
        $params = [];
        if ($search !== '') {
            $where = ' WHERE name LIKE :name OR iso2 LIKE :iso2 OR CAST(provider_id AS CHAR) LIKE :provider';
            $pattern = '%' . $search . '%';
            $params = ['name' => $pattern, 'iso2' => $pattern, 'provider' => $pattern];
        }

        $count = $pdo->prepare('SELECT COUNT(*) FROM provider_countries' . $where);
        $count->execute($params);
        $total = (int) $count->fetchColumn();
        $pageCount = max(1, (int) ceil($total / $pageSize));
        $page = min($page, $pageCount);
        $offset = ($page - 1) * $pageSize;

        $stmt = $pdo->prepare('
            SELECT provider_id, name, iso2
            FROM provider_countries' . $where . '
            ORDER BY provider_id, name, id
            LIMIT :limit OFFSET :offset
        ');
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $pageSize, PDO::PARAM_INT);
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
        'page_size' => $pageSize,
        'page_count' => $pageCount
    ]);
}
