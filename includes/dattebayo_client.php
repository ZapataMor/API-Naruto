<?php
declare(strict_types=1);

const DATTEBAYO_API_URL = 'https://dattebayo-api.onrender.com/characters';

function fetchDattebayoCharacters(string $name = '', int $page = 1, int $limit = 12): array
{
    $query = http_build_query([
        'name' => $name !== '' ? $name : null,
        'page' => max($page, 1),
        'limit' => max(min($limit, 50), 1),
    ]);

    $url = DATTEBAYO_API_URL . '?' . $query;
    $response = performJsonRequest($url);
    $characters = $response['characters'] ?? [];

    if (!is_array($characters)) {
        throw new RuntimeException('La API de Dattebayo devolvio un formato inesperado.');
    }

    return [
        'characters' => array_map('normalizeDattebayoCharacter', $characters),
        'meta' => [
            'currentPage' => (int) ($response['currentPage'] ?? 1),
            'pageSize' => (int) ($response['pageSize'] ?? count($characters)),
            'total' => (int) ($response['total'] ?? count($characters)),
            'endpoint' => $url,
        ],
    ];
}

function performJsonRequest(string $url): array
{
    if (function_exists('curl_init')) {
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);

        $body = curl_exec($curl);
        $statusCode = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        curl_close($curl);

        if ($body === false || $error !== '') {
            throw new RuntimeException('No fue posible consultar la API de Dattebayo.');
        }

        if ($statusCode >= 400) {
            throw new RuntimeException('La API de Dattebayo respondio con error HTTP ' . $statusCode . '.');
        }
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "Accept: application/json\r\n",
                'timeout' => 20,
            ],
        ]);

        $body = @file_get_contents($url, false, $context);

        if ($body === false) {
            throw new RuntimeException('No fue posible consultar la API de Dattebayo.');
        }
    }

    $decoded = json_decode((string) $body, true);

    if (!is_array($decoded)) {
        throw new RuntimeException('La API de Dattebayo no devolvio JSON valido.');
    }

    return $decoded;
}

function normalizeDattebayoCharacter(array $character): array
{
    return [
        'external_id' => (int) ($character['id'] ?? 0),
        'name' => (string) ($character['name'] ?? 'Sin nombre'),
        'images' => array_values(array_filter((array) ($character['images'] ?? []), 'is_string')),
        'jutsu' => array_values(array_filter((array) ($character['jutsu'] ?? []), 'is_string')),
        'nature_types' => array_values(array_filter((array) ($character['natureType'] ?? []), 'is_string')),
        'debut' => is_array($character['debut'] ?? null) ? $character['debut'] : [],
        'family' => is_array($character['family'] ?? null) ? $character['family'] : [],
        'personal' => is_array($character['personal'] ?? null) ? $character['personal'] : [],
        'rank' => is_array($character['rank'] ?? null) ? $character['rank'] : [],
        'tools' => array_values(array_filter((array) ($character['tools'] ?? []), 'is_string')),
        'voice_actors' => is_array($character['voiceActors'] ?? null) ? $character['voiceActors'] : [],
        'raw_payload' => $character,
        'origin_source' => 'dattebayo',
        'last_synced_at' => date('Y-m-d H:i:s'),
    ];
}
