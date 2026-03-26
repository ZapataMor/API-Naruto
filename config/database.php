<?php
declare(strict_types=1);

function databaseConfig(): array
{
    return [
        'host' => '127.0.0.1',
        'port' => '3306',
        'database' => 'naruto_app',
        'username' => 'root',
        'password' => 'luis17902912',
    ];
}

function database(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $config = databaseConfig();
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $config['host'],
        $config['port'],
        $config['database']
    );

    try {
        $pdo = new PDO(
            $dsn,
            $config['username'],
            $config['password'],
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $exception) {
        http_response_code(500);
        exit('No fue posible conectar con MySQL. Revisa config/database.php');
    }

    return $pdo;
}
