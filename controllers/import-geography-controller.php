<?php

function index(): void
{
    require '../pages/import-geography.php';
}

function import(): bool
{
    require '../helpers/to.php';

    $requestData = getRequestData();
    $service = $requestData['provider'];

    if (!in_array($service, getTouroperatorList())) {
        return false;
    }

    require '../services/' . $service . '.php';

    $result = get_geography();

    // save geography
    save_geography($result);

    return json_response(['response' => $result]);
}

function save_geography(array $records): bool
{
    require '../database/connection.php';
    $pdo = get_PDO();

    $providerId = 1;

    $providerCountries = [];
    $providerRegions = [];

    $stats = [
        'created' => 0,
        'updated' => 0
    ];

    // Ordinea de procesare: country -> region -> city
    $order = [
        'country' => 1,
        'region' => 2,
        'city' => 3
    ];

    usort($records, function ($a, $b) use ($order) {
        return ($order[$a['type']]) <=> ($order[$b['type']]);
    });

    try {

        $pdo->beginTransaction();

        foreach ($records as $record) {

            $externalId = $record['external_id'];
            $name = $record['name'];
            $type = $record['type'];

            /*
             * COUNTRY
             */

            if ($type === 'country') {

                $iso2 = $record['iso2'];

                // Verificăm ID-ul furnizorului
                $stmt = $pdo->prepare(
                    'SELECT id, master_country_id
                     FROM provider_countries
                     WHERE provider_id = :provider_id
                     AND external_id = :external_id'
                );

                $stmt->execute([
                    'provider_id' => $providerId,
                    'external_id' => $externalId
                ]);

                $existing = $stmt->fetch();

                if ($existing) {

                    // Actualizăm datele furnizorului
                    $stmt = $pdo->prepare(
                        'UPDATE provider_countries
                         SET name = :name,
                             iso2 = :iso2
                         WHERE id = :id'
                    );

                    $stmt->execute([
                        'name' => $name,
                        'iso2' => $iso2,
                        'id' => $existing['id']
                    ]);

                    $providerCountryId = $existing['id'];
                    $masterCountryId = $existing['master_country_id'];

                    $stats['updated']++;

                } else {

                    // Creăm țara în master
                    $stmt = $pdo->prepare(
                        'INSERT INTO master_countries
                         (name, iso2)
                         VALUES (:name, :iso2)'
                    );

                    $stmt->execute([
                        'name' => $name,
                        'iso2' => $iso2
                    ]);

                    $masterCountryId = $pdo->lastInsertId();

                    // Creăm asocierea provider
                    $stmt = $pdo->prepare(
                        'INSERT INTO provider_countries
                         (provider_id, master_country_id,
                          external_id, name, iso2)
                         VALUES
                         (:provider_id, :master_id,
                          :external_id, :name, :iso2)'
                    );

                    $stmt->execute([
                        'provider_id' => $providerId,
                        'master_id' => $masterCountryId,
                        'external_id' => $externalId,
                        'name' => $name,
                        'iso2' => $iso2
                    ]);

                    $providerCountryId = $pdo->lastInsertId();

                    $stats['created']++;
                }

                $providerCountries[$externalId] = [
                    'id' => $providerCountryId,
                    'master_id' => $masterCountryId
                ];
            }

            /*
             * REGION
             */

            
            elseif ($type === 'region') {

                $parentId = $record['parent_external_id'];

                if (!isset($providerCountries[$parentId])) {
                    throw new RuntimeException(
                        "Country not found for region: $name"
                    );
                }

                $providerCountryId =
                    $providerCountries[$parentId]['id'];

                $masterCountryId =
                    $providerCountries[$parentId]['master_id'];

                // Verificăm ID-ul furnizorului
                $stmt = $pdo->prepare(
                    'SELECT id, master_region_id
                     FROM provider_regions
                     WHERE provider_id = :provider_id
                     AND external_id = :external_id'
                );

                $stmt->execute([
                    'provider_id' => $providerId,
                    'external_id' => $externalId
                ]);

                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing) {

                    // Păstrăm asocierea master existentă
                    $stmt = $pdo->prepare(
                        'UPDATE provider_regions
                         SET name = :name
                         WHERE id = :id'
                    );

                    $stmt->execute([
                        'name' => $name,
                        'id' => $existing['id']
                    ]);

                    $providerRegionId = $existing['id'];
                    $masterRegionId = $existing['master_region_id'];

                    $stats['updated']++;

                } else {

                    // Creăm regiunea în master
                    $stmt = $pdo->prepare(
                        'INSERT INTO master_regions
                         (country_id, name)
                         VALUES (:country_id, :name)'
                    );

                    $stmt->execute([
                        'country_id' => $masterCountryId,
                        'name' => $name
                    ]);

                    $masterRegionId = $pdo->lastInsertId();

                    // Creăm asocierea provider
                    $stmt = $pdo->prepare(
                        'INSERT INTO provider_regions
                         (provider_id, master_region_id,
                          provider_country_id, external_id, name)
                         VALUES
                         (:provider_id, :master_id,
                          :country_id, :external_id, :name)'
                    );

                    $stmt->execute([
                        'provider_id' => $providerId,
                        'master_id' => $masterRegionId,
                        'country_id' => $providerCountryId,
                        'external_id' => $externalId,
                        'name' => $name
                    ]);

                    $providerRegionId = $pdo->lastInsertId();

                    $stats['created']++;
                }

                $providerRegions[$externalId] = [
                    'id' => $providerRegionId,
                    'master_id' => $masterRegionId
                ];
            }

            /*
             * CITY
             */

            elseif ($type === 'city') {

                $parentId = $record['parent_external_id'];

                if (!isset($providerRegions[$parentId])) {
                    throw new RuntimeException(
                        "Region not found for city: $name"
                    );
                }

                $providerRegionId =
                    $providerRegions[$parentId]['id'];

                $masterRegionId =
                    $providerRegions[$parentId]['master_id'];

                // Verificăm ID-ul furnizorului
                $stmt = $pdo->prepare(
                    'SELECT id, master_city_id
                     FROM provider_cities
                     WHERE provider_id = :provider_id
                     AND external_id = :external_id'
                );

                $stmt->execute([
                    'provider_id' => $providerId,
                    'external_id' => $externalId
                ]);

                $existing = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($existing) {

                    // Păstrăm asocierea master existentă
                    $stmt = $pdo->prepare(
                        'UPDATE provider_cities
                         SET name = :name
                         WHERE id = :id'
                    );

                    $stmt->execute([
                        'name' => $name,
                        'id' => $existing['id']
                    ]);

                    $stats['updated']++;

                } else {

                    // Creăm orașul în master
                    $stmt = $pdo->prepare(
                        'INSERT INTO master_cities
                         (country_id, region_id, name)
                         VALUES (:country_id, :region_id, :name)'
                    );

                    // Țara este preluată din regiunea master
                    $stmtCountry = $pdo->prepare(
                        'SELECT country_id
                         FROM master_regions
                         WHERE id = :region_id'
                    );

                    $stmtCountry->execute([
                        'region_id' => $masterRegionId
                    ]);

                    $masterCountryId = $stmtCountry->fetchColumn();

                    if ($masterCountryId === false) {
                        throw new RuntimeException(
                            "Master region not found for city: $name"
                        );
                    }

                    $stmt->execute([
                        'country_id' => $masterCountryId,
                        'region_id' => $masterRegionId,
                        'name' => $name
                    ]);

                    $masterCityId = $pdo->lastInsertId();

                    // Creăm asocierea provider
                    $stmt = $pdo->prepare(
                        'INSERT INTO provider_cities
                         (provider_id, master_city_id,
                          provider_region_id, external_id, name)
                         VALUES
                         (:provider_id, :master_id,
                          :region_id, :external_id, :name)'
                    );

                    $stmt->execute([
                        'provider_id' => $providerId,
                        'master_id' => $masterCityId,
                        'region_id' => $providerRegionId,
                        'external_id' => $externalId,
                        'name' => $name
                    ]);

                    $stats['created']++;
                }
            }

            else {
                throw new RuntimeException(
                    "Unknown geography type: $type"
                );
            }
        }

        $pdo->commit();

        return true;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }
}