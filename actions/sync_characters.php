<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$name = trim((string) ($_POST['name'] ?? ''));
$page = max((int) ($_POST['page'] ?? 1), 1);
$limit = max(min((int) ($_POST['limit'] ?? 12), 50), 1);
$charactersPayload = trim((string) ($_POST['characters_payload'] ?? ''));

function incomingCharacters(string $payload): array
{
    if ($payload === '') {
        return [];
    }

    $decoded = json_decode($payload, true);

    if (!is_array($decoded)) {
        throw new RuntimeException('La respuesta recibida desde el navegador no es valida.');
    }

    if (isset($decoded['characters']) && is_array($decoded['characters'])) {
        return $decoded['characters'];
    }

    if (array_is_list($decoded)) {
        return $decoded;
    }

    throw new RuntimeException('No se encontraron personajes en la respuesta recibida.');
}

try {
    $rawCharacters = incomingCharacters($charactersPayload);

    if (count($rawCharacters) === 0) {
        $response = fetchDattebayoCharacters($name, $page, $limit);
        $rawCharacters = $response['characters'];
    }

    $imported = 0;

    foreach ($rawCharacters as $rawCharacter) {
        $character = array_key_exists('external_id', $rawCharacter)
            ? $rawCharacter
            : normalizeDattebayoCharacter($rawCharacter);

        upsertRemoteCharacter($pdo, $character);
        $imported++;
    }

    recordSyncLog($pdo, $name, $page, $limit, $imported, 'SUCCESS');
    setFlash('success', 'Sincronizacion completada. Se importaron ' . $imported . ' personajes.');
} catch (Throwable $throwable) {
    recordSyncLog($pdo, $name, $page, $limit, 0, 'FAILED', $throwable->getMessage());
    setFlash('danger', 'No fue posible sincronizar con Dattebayo.');
}

$query = $name !== '' ? '?search=' . urlencode($name) : '';
redirectTo(appUrl($query === '' ? '' : $query));
