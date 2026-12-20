<?php

function index() {
    require '../pages/import-hotels.php';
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

    $result = get_hotels();

    save_hotels($result['hotels']);

    return json_response(['response' => $result]);
}


function save_hotels(array $records): bool
{

    require '../database/connection.php';
    $pdo = get_PDO();

    $providerId = 1;

    $saved = 0;

    $pdo->beginTransaction();

    try {
        // Verificăm dacă hotelul furnizorului există deja.
        $findProviderHotel = $pdo->prepare("
            SELECT id, hotel_id
            FROM provider_hotels
            WHERE provider_id = :provider_id
              AND external_id = :external_id
            LIMIT 1
        ");

        // Căutăm orașul furnizorului și obținem ID-ul master.
        $findCity = $pdo->prepare("
            SELECT master_city_id
            FROM provider_cities
            WHERE provider_id = :provider_id
              AND external_id = :external_id
            LIMIT 1
        ");

        // Inserăm hotelul în catalogul central.
        $insertHotel = $pdo->prepare("
            INSERT INTO hotels (
                name, stars, city_id, address, description,
                latitude, longitude
            ) VALUES (
                :name, :stars, :city_id, :address, :description,
                :latitude, :longitude
            )
        ");

        // Inserăm hotelul furnizorului.
        $insertProviderHotel = $pdo->prepare("
            INSERT INTO provider_hotels (
                provider_id, hotel_id, external_id,
                name, stars, city_id, address,
                latitude, longitude, description
            ) VALUES (
                :provider_id, :hotel_id, :external_id,
                :name, :stars, :city_id, :address,
                :latitude, :longitude, :description
            )
        ");

        // Actualizăm exclusiv datele furnizorului.
        $updateProviderHotel = $pdo->prepare("
            UPDATE provider_hotels SET
                name = :name,
                stars = :stars,
                city_id = :city_id,
                address = :address,
                latitude = :latitude,
                longitude = :longitude,
                description = :description
            WHERE id = :id
        ");

        // Asociem o înregistrare existentă cu un hotel master.
        $linkProviderHotel = $pdo->prepare("
            UPDATE provider_hotels
            SET hotel_id = :hotel_id
            WHERE id = :id
        ");

        $deleteImages = $pdo->prepare("
            DELETE FROM provider_hotel_images
            WHERE provider_hotel_id = :hotel_id
        ");

        $insertImage = $pdo->prepare("
            INSERT INTO provider_hotel_images (
                provider_hotel_id, image_url, position
            ) VALUES (
                :hotel_id, :image_url, :position
            )
        ");

        $findFacility = $pdo->prepare("
            SELECT id
            FROM provider_facilities
            WHERE provider_id = :provider_id
              AND name = :name
            LIMIT 1
        ");

        $insertFacility = $pdo->prepare("
            INSERT INTO provider_facilities (
                provider_id, name
            ) VALUES (
                :provider_id, :name
            )
        ");

        $deleteHotelFacilities = $pdo->prepare("
            DELETE FROM provider_hotel_facilities
            WHERE provider_hotel_id = :hotel_id
        ");

        $insertHotelFacility = $pdo->prepare("
            INSERT INTO provider_hotel_facilities (
                provider_hotel_id, provider_facility_id
            ) VALUES (
                :hotel_id, :facility_id
            )
        ");

        $processed = 0;

        foreach ($records as $hotel) {

            $externalId = trim((string)($hotel['external_id'] ?? ''));
            $name = trim((string)($hotel['name'] ?? ''));

            if ($externalId === '' || $name === '') {
                throw new RuntimeException(
                    'Hotel fără external_id sau name.'
                );
            }

            // Rezolvăm orașul în geografia master.
            $masterCityId = null;
            $externalCityId = $hotel['city_id'] ?? null;

            if ($externalCityId !== null && $externalCityId !== '') {

                $findCity->execute([
                    'provider_id' => $providerId,
                    'external_id' => $externalCityId
                ]);

                $masterCityId = $findCity->fetchColumn();

                if ($masterCityId === false) {
                    throw new RuntimeException(
                        "Orașul {$externalCityId} nu are mapare master."
                    );
                }
            }

            $data = [
                'name' => $name,
                'stars' => $hotel['stars'] ?? null,
                'city_id' => $masterCityId,
                'address' => $hotel['address'] ?? null,
                'latitude' => $hotel['latitude'] ?? null,
                'longitude' => $hotel['longitude'] ?? null,
                'description' => $hotel['description'] ?? null
            ];

            // Verificăm existența hotelului la furnizor.
            $findProviderHotel->execute([
                'provider_id' => $providerId,
                'external_id' => $externalId
            ]);

            $existing = $findProviderHotel->fetch(PDO::FETCH_ASSOC);

            if ($existing) {

                $providerHotelId = (int)$existing['id'];

                // Dacă nu are încă hotel master, îl creăm și îl asociem.
                if ($existing['hotel_id'] === null) {

                    $insertHotel->execute($data);
                    $masterHotelId = (int)$pdo->lastInsertId();

                    $linkProviderHotel->execute([
                        'hotel_id' => $masterHotelId,
                        'id' => $providerHotelId
                    ]);
                }

                // Actualizăm numai datele furnizorului.
                $updateProviderHotel->execute([
                    'id' => $providerHotelId,
                    'name' => $data['name'],
                    'stars' => $data['stars'],
                    'city_id' => $data['city_id'],
                    'address' => $data['address'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'description' => $data['description']
                ]);

            } else {

                // Hotel nou: îl adăugăm întâi în catalogul central.
                $insertHotel->execute($data);
                $masterHotelId = (int)$pdo->lastInsertId();

                // Apoi îl înregistrăm la furnizor.
                $insertProviderHotel->execute([
                    'provider_id' => $providerId,
                    'hotel_id' => $masterHotelId,
                    'external_id' => $externalId,
                    'name' => $data['name'],
                    'stars' => $data['stars'],
                    'city_id' => $data['city_id'],
                    'address' => $data['address'],
                    'latitude' => $data['latitude'],
                    'longitude' => $data['longitude'],
                    'description' => $data['description']
                ]);

                $providerHotelId = (int)$pdo->lastInsertId();
            }

            // Actualizăm imaginile.
            $deleteImages->execute([
                'hotel_id' => $providerHotelId
            ]);

            foreach (($hotel['images'] ?? []) as $position => $imageUrl) {

                if (!is_string($imageUrl) || trim($imageUrl) === '') {
                    continue;
                }

                $insertImage->execute([
                    'hotel_id' => $providerHotelId,
                    'image_url' => $imageUrl,
                    'position' => $position
                ]);
            }

            // Actualizăm facilitățile.
            $deleteHotelFacilities->execute([
                'hotel_id' => $providerHotelId
            ]);

            $facilityNames = array_unique(
                array_filter(
                    array_map(
                        fn($value) => trim((string)$value),
                        $hotel['facilities'] ?? []
                    )
                )
            );

            foreach ($facilityNames as $facilityName) {

                $findFacility->execute([
                    'provider_id' => $providerId,
                    'name' => $facilityName
                ]);

                $facilityId = $findFacility->fetchColumn();

                if ($facilityId === false) {

                    $insertFacility->execute([
                        'provider_id' => $providerId,
                        'name' => $facilityName
                    ]);

                    $facilityId = $pdo->lastInsertId();
                }

                $insertHotelFacility->execute([
                    'hotel_id' => $providerHotelId,
                    'facility_id' => $facilityId
                ]);
            }

            $processed++;
        }

        $pdo->commit();

        return $processed;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        throw $e;
    }

    return true;
}