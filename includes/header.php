<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? 'Naruto Characters CRUD';
$flash = $flash ?? pullFlash();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(appUrl('assets/css/styles.css')) ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg app-navbar">
        <div class="container">
            <a class="navbar-brand" href="<?= e(appUrl()) ?>">Naruto CRUD</a>
            <a class="btn btn-outline-light btn-sm" href="<?= e(appUrl()) ?>">Inicio</a>
        </div>
    </nav>

    <main class="pb-5">
        <div class="container py-4">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e(bootstrapAlertClass((string) $flash['type'])) ?> border-0 shadow-sm">
                    <?= e((string) $flash['message']) ?>
                </div>
            <?php endif; ?>
