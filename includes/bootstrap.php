<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/character_repository.php';
require_once __DIR__ . '/dattebayo_client.php';

$pdo = database();
