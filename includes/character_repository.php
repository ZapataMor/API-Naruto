<?php
declare(strict_types=1);

function findCharacters(PDO $pdo, string $search = '', bool $includeDeleted = false): array
{
    $sql = '
        SELECT *
        FROM characters
        WHERE (:search = "" OR name LIKE :search_like)
          AND (:include_deleted = 1 OR deleted_at IS NULL)
        ORDER BY updated_at DESC, name ASC
    ';

    $statement = $pdo->prepare($sql);
    $statement->execute([
        'search' => $search,
        'search_like' => '%' . $search . '%',
        'include_deleted' => $includeDeleted ? 1 : 0,
    ]);

    $rows = $statement->fetchAll();
    return array_map('mapCharacterRow', $rows ?: []);
}

function findCharacterById(PDO $pdo, int $id, bool $includeDeleted = false): ?array
{
    $sql = '
        SELECT *
        FROM characters
        WHERE id = :id
          AND (:include_deleted = 1 OR deleted_at IS NULL)
        LIMIT 1
    ';

    $statement = $pdo->prepare($sql);
    $statement->execute([
        'id' => $id,
        'include_deleted' => $includeDeleted ? 1 : 0,
    ]);

    $row = $statement->fetch();
    return is_array($row) ? mapCharacterRow($row) : null;
}

function upsertRemoteCharacter(PDO $pdo, array $character): void
{
    $statement = $pdo->prepare(
        '
        INSERT INTO characters (
            external_id,
            name,
            images_json,
            jutsu_json,
            nature_types_json,
            debut_json,
            family_json,
            personal_json,
            rank_json,
            tools_json,
            voice_actors_json,
            raw_payload,
            origin_source,
            last_synced_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            name = VALUES(name),
            images_json = VALUES(images_json),
            jutsu_json = VALUES(jutsu_json),
            nature_types_json = VALUES(nature_types_json),
            debut_json = VALUES(debut_json),
            family_json = VALUES(family_json),
            personal_json = VALUES(personal_json),
            rank_json = VALUES(rank_json),
            tools_json = VALUES(tools_json),
            voice_actors_json = VALUES(voice_actors_json),
            raw_payload = VALUES(raw_payload),
            origin_source = VALUES(origin_source),
            last_synced_at = VALUES(last_synced_at),
            deleted_at = NULL,
            updated_at = CURRENT_TIMESTAMP
        '
    );

    $statement->execute(characterStatementValues($character));
}

function softDeleteCharacter(PDO $pdo, int $id): void
{
    $statement = $pdo->prepare(
        '
        UPDATE characters
        SET deleted_at = CURRENT_TIMESTAMP
        WHERE id = ?
        '
    );

    $statement->execute([$id]);
}

function recordSyncLog(PDO $pdo, string $search, int $page, int $limit, int $importedCount, string $status, ?string $errorMessage = null): void
{
    $statement = $pdo->prepare(
        '
        INSERT INTO character_sync_logs (
            requested_name,
            requested_page,
            requested_limit,
            imported_count,
            status,
            error_message
        ) VALUES (?, ?, ?, ?, ?, ?)
        '
    );

    $statement->execute([$search !== '' ? $search : null, $page, $limit, $importedCount, $status, $errorMessage]);
}

function mapCharacterRow(array $row): array
{
    return [
        'id' => (int) $row['id'],
        'external_id' => $row['external_id'] !== null ? (int) $row['external_id'] : null,
        'name' => (string) $row['name'],
        'images' => decodeJsonField($row['images_json'], []),
        'jutsu' => decodeJsonField($row['jutsu_json'], []),
        'nature_types' => decodeJsonField($row['nature_types_json'], []),
        'debut' => decodeJsonField($row['debut_json'], []),
        'family' => decodeJsonField($row['family_json'], []),
        'personal' => decodeJsonField($row['personal_json'], []),
        'rank' => decodeJsonField($row['rank_json'], []),
        'tools' => decodeJsonField($row['tools_json'], []),
        'voice_actors' => decodeJsonField($row['voice_actors_json'], []),
        'raw_payload' => decodeJsonField($row['raw_payload'], []),
        'origin_source' => (string) $row['origin_source'],
        'last_synced_at' => $row['last_synced_at'],
        'created_at' => $row['created_at'],
        'updated_at' => $row['updated_at'],
        'deleted_at' => $row['deleted_at'],
    ];
}

function decodeJsonField(?string $value, array $default): array
{
    if ($value === null || $value === '') {
        return $default;
    }

    $decoded = json_decode($value, true);
    return is_array($decoded) ? $decoded : $default;
}

function characterStatementValues(array $character): array
{
    return [
        $character['external_id'] ?? null,
        $character['name'],
        json_encode($character['images'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['jutsu'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['nature_types'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['debut'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['family'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['personal'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['rank'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['tools'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['voice_actors'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        json_encode($character['raw_payload'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        $character['origin_source'] ?? 'local',
        $character['last_synced_at'] ?? null,
    ];
}
