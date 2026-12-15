<?php

function get_hotels(): array
{
    // Request către API-ul Amara

    $response = '{"a":"b"}';

    $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
    

    return $data['hotels'] ?? [];
}