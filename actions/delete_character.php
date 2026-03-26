<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id <= 0 || !findCharacterById($pdo, $id, true)) {
    setFlash('danger', 'El personaje que intentas eliminar no existe.');
    redirectTo(appUrl());
}

softDeleteCharacter($pdo, $id);
setFlash('warning', 'Personaje eliminado del CRUD local.');
redirectTo(appUrl());
