<?php
declare(strict_types=1);

function appUrl(string $path = ''): string
{
    $basePath = appBasePath();

    if ($path === '') {
        return $basePath === '' ? '/' : $basePath . '/';
    }

    if (str_starts_with($path, '?')) {
        return ($basePath === '' ? '/' : $basePath . '/') . ltrim($path, '/');
    }

    return ($basePath === '' ? '' : $basePath) . '/' . ltrim($path, '/');
}

function appBasePath(): string
{
    static $basePath = null;

    if ($basePath !== null) {
        return $basePath;
    }

    $projectRoot = realpath(__DIR__ . '/..');
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : null;

    if ($projectRoot && $documentRoot) {
        $normalizedProject = str_replace('\\', '/', $projectRoot);
        $normalizedDocument = str_replace('\\', '/', $documentRoot);

        if (str_starts_with(strtolower($normalizedProject), strtolower($normalizedDocument))) {
            $relative = trim(substr($normalizedProject, strlen($normalizedDocument)), '/');
            $basePath = $relative === '' ? '' : '/' . $relative;
            return $basePath;
        }
    }

    $basePath = '';
    return $basePath;
}

function redirectTo(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pullFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function setOldInput(array $input): void
{
    $_SESSION['old_input'] = $input;
}

function pullOldInput(): array
{
    $input = $_SESSION['old_input'] ?? [];
    unset($_SESSION['old_input']);

    return is_array($input) ? $input : [];
}

function setFormErrors(array $errors): void
{
    $_SESSION['form_errors'] = $errors;
}

function pullFormErrors(): array
{
    $errors = $_SESSION['form_errors'] ?? [];
    unset($_SESSION['form_errors']);

    return is_array($errors) ? $errors : [];
}

function textareaToArray(string $value): array
{
    $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];
    $items = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);

        if ($trimmed !== '') {
            $items[] = $trimmed;
        }
    }

    return array_values(array_unique($items));
}

function decodeJsonTextarea(string $value): array
{
    $trimmed = trim($value);

    if ($trimmed === '') {
        return [];
    }

    $decoded = json_decode($trimmed, true);

    if (!is_array($decoded)) {
        throw new InvalidArgumentException('Uno de los bloques JSON no es valido.');
    }

    return $decoded;
}

function encodePrettyJson(mixed $value): string
{
    $json = json_encode(
        $value,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    return $json === false ? '{}' : $json;
}

function isAssocArray(array $value): bool
{
    if ($value === []) {
        return false;
    }

    return array_keys($value) !== range(0, count($value) - 1);
}

function formatDataKey(string|int $key): string
{
    $normalized = preg_replace('/(?<!^)[A-Z]/', ' $0', (string) $key);
    $normalized = str_replace(['_', '-'], ' ', (string) $normalized);
    $normalized = preg_replace('/\s+/', ' ', (string) $normalized);

    return ucfirst(trim((string) $normalized));
}

function renderStructuredData(mixed $value): string
{
    if (is_array($value)) {
        if ($value === []) {
            return '<p class="data-empty mb-0">Sin datos registrados.</p>';
        }

        if (!isAssocArray($value) && allScalarValues($value)) {
            $items = array_map(
                static fn(mixed $item): string => '<li class="data-chip">' . e((string) $item) . '</li>',
                $value
            );

            return '<ul class="data-chip-list">' . implode('', $items) . '</ul>';
        }

        $items = [];

        if (isAssocArray($value)) {
            foreach ($value as $key => $item) {
                $items[] =
                    '<li class="data-entry">'
                    . '<span class="data-label">' . e(formatDataKey((string) $key)) . '</span>'
                    . '<div class="data-content">' . renderStructuredData($item) . '</div>'
                    . '</li>';
            }
        } else {
            foreach ($value as $item) {
                $items[] =
                    '<li class="data-entry data-entry-loose">'
                    . '<div class="data-content">' . renderStructuredData($item) . '</div>'
                    . '</li>';
            }
        }

        return '<ul class="data-list">' . implode('', $items) . '</ul>';
    }

    if ($value === null || $value === '') {
        return '<span class="data-text text-secondary">Sin dato</span>';
    }

    return '<span class="data-text">' . e((string) $value) . '</span>';
}

function allScalarValues(array $items): bool
{
    foreach ($items as $item) {
        if (is_array($item) || is_object($item)) {
            return false;
        }
    }

    return true;
}

function firstCharacterImage(array $character): string
{
    return $character['images'][0] ?? 'https://via.placeholder.com/600x360?text=Naruto+Character';
}

function characterClan(array $character): string
{
    $personal = $character['personal'] ?? [];
    $clan = $personal['clan'] ?? '';

    return is_string($clan) && $clan !== '' ? $clan : 'Sin clan';
}

function characterClassification(array $character): string
{
    $classification = $character['personal']['classification'] ?? [];

    if (is_array($classification) && count($classification) > 0) {
        return (string) $classification[0];
    }

    if (is_string($classification) && $classification !== '') {
        return $classification;
    }

    return 'Sin clasificacion';
}

function formatDateTime(?string $value): string
{
    if (!$value) {
        return 'Sin fecha';
    }

    $date = date_create($value);
    return $date ? $date->format('Y-m-d H:i') : $value;
}

function bootstrapAlertClass(string $type): string
{
    return match ($type) {
        'success' => 'success',
        'danger' => 'danger',
        'warning' => 'warning',
        default => 'info',
    };
}
