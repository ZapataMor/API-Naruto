<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$character = $id > 0 ? findCharacterById($pdo, $id, true) : null;

if (!$character) {
    setFlash('danger', 'No se encontro el personaje solicitado.');
    redirectTo(appUrl());
}

$pageTitle = 'Detalle del personaje';
$flash = pullFlash();

require __DIR__ . '/includes/header.php';
?>
<section class="row g-4">
    <div class="col-lg-5">
        <article class="surface-card bg-white overflow-hidden">
            <img src="<?= e(firstCharacterImage($character)) ?>" class="w-100" alt="<?= e($character['name']) ?>" style="height: 420px; object-fit: cover;">
            <div class="p-4">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge rounded-pill badge-soft"><?= e(characterClan($character)) ?></span>
                    <span class="badge rounded-pill <?= $character['origin_source'] === 'dattebayo' ? 'badge-source' : 'badge-local' ?>">
                        <?= e(ucfirst($character['origin_source'])) ?>
                    </span>
                </div>
                <h1 class="h2 mb-1"><?= e($character['name']) ?></h1>
                <p class="text-secondary mb-4"><?= e(characterClassification($character)) ?></p>
                <div class="detail-block">
                    <div class="mb-2"><strong>ID interno:</strong> <?= e((string) $character['id']) ?></div>
                    <div class="mb-2"><strong>ID externo:</strong> <?= e((string) ($character['external_id'] ?? 'Sin id')) ?></div>
                    <div class="mb-2"><strong>Ultima sincronizacion:</strong> <?= e(formatDateTime($character['last_synced_at'])) ?></div>
                    <div><strong>Ultima actualizacion:</strong> <?= e(formatDateTime($character['updated_at'])) ?></div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="<?= e(appUrl()) ?>" class="btn btn-outline-dark">Volver</a>
                </div>
            </div>
        </article>
    </div>

    <div class="col-lg-7">
        <div class="row g-4">
            <div class="col-md-6">
                <section class="surface-card bg-white p-4 h-100">
                    <h2 class="h5">Jutsus</h2>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <?php foreach ($character['jutsu'] as $item): ?>
                            <span class="badge text-bg-dark"><?= e((string) $item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="col-md-6">
                <section class="surface-card bg-white p-4 h-100">
                    <h2 class="h5">Naturalezas de chakra</h2>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <?php foreach ($character['nature_types'] as $item): ?>
                            <span class="badge text-bg-warning"><?= e((string) $item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="col-md-6">
                <section class="surface-card bg-white p-4 h-100">
                    <h2 class="h5">Herramientas</h2>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <?php foreach ($character['tools'] as $item): ?>
                            <span class="badge text-bg-secondary"><?= e((string) $item) ?></span>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="col-md-6">
                <section class="surface-card bg-white p-4 h-100">
                    <h2 class="h5">Imagenes</h2>
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <?php foreach ($character['images'] as $item): ?>
                            <a href="<?= e((string) $item) ?>" class="btn btn-outline-danger btn-sm" target="_blank" rel="noreferrer">Abrir imagen</a>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <div class="col-12">
                <section class="surface-card bg-white p-4">
                    <h2 class="h5">Debut</h2>
                    <div class="data-panel mt-3"><?= renderStructuredData($character['debut']) ?></div>
                </section>
            </div>

            <div class="col-12">
                <section class="surface-card bg-white p-4">
                    <h2 class="h5">Familia</h2>
                    <div class="data-panel mt-3"><?= renderStructuredData($character['family']) ?></div>
                </section>
            </div>

            <div class="col-12">
                <section class="surface-card bg-white p-4">
                    <h2 class="h5">Datos personales</h2>
                    <div class="data-panel mt-3"><?= renderStructuredData($character['personal']) ?></div>
                </section>
            </div>

            <div class="col-md-6">
                <section class="surface-card bg-white p-4">
                    <h2 class="h5">Rango</h2>
                    <div class="data-panel mt-3"><?= renderStructuredData($character['rank']) ?></div>
                </section>
            </div>

            <div class="col-md-6">
                <section class="surface-card bg-white p-4 h-100">
                    <h2 class="h5">Actores de voz</h2>
                    <div class="data-panel mt-3"><?= renderStructuredData($character['voice_actors']) ?></div>
                </section>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
