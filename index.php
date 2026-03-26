<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$search = trim((string) ($_GET['search'] ?? ''));
$includeDeleted = isset($_GET['include_deleted']) && $_GET['include_deleted'] === '1';
$characters = findCharacters($pdo, $search, $includeDeleted);
$pageTitle = 'Panel de personajes';
$flash = pullFlash();

require __DIR__ . '/includes/header.php';
?>
<section class="hero-panel p-4 p-lg-5 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <span class="badge rounded-pill text-bg-warning text-dark mb-3">HTML + CSS + Bootstrap</span>
            <h1 class="hero-title mb-3">Modulo CRUD de personajes de Naruto</h1>
            <p class="hero-copy mb-4">
                Aplicativo visual para consultar, importar, guardar y administrar personajes desde la API de Dattebayo
                de forma controlada dentro de una base de datos MySQL local.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <span class="stat-chip"><?= count($characters) ?> personajes en pantalla</span>
                <span class="stat-chip">Sincronizacion manual controlada</span>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="surface-card p-4 bg-white text-dark">
                <h2 class="h4 mb-3">Sincronizar desde Dattebayo</h2>
                <form id="sync-form" action="<?= e(appUrl('actions/sync_characters.php')) ?>" method="post" class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nombre del personaje</label>
                        <input type="text" name="name" class="form-control" placeholder="Naruto, Sakura, Kakashi">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pagina</label>
                        <input type="number" name="page" class="form-control" min="1" value="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Limite</label>
                        <input type="number" name="limit" class="form-control" min="1" max="50" value="12">
                    </div>
                    <input type="hidden" name="characters_payload" id="characters-payload">
                    <div class="col-12 d-grid">
                        <button type="submit" class="btn btn-danger" id="sync-submit">Importar personajes al CRUD</button>
                    </div>
                    <div class="col-12">
                        <div class="form-hint" id="sync-status">La importacion toma los personajes desde la API y luego los guarda en tu base de datos local.</div>
                    </div>
                </form>
                <noscript>
                    <p class="form-hint mt-3 mb-0">Debes tener JavaScript activo para importar personajes desde la API.</p>
                </noscript>
            </div>
        </div>
    </div>
</section>

<section class="surface-card p-4 mb-4 bg-white">
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3">
        <div>
            <h2 class="h4 mb-1">Buscar personajes guardados</h2>
            <p class="text-secondary mb-0">Usa el CRUD local para observar, editar o eliminar personajes.</p>
        </div>
        <form method="get" class="row g-2 align-items-end">
            <div class="col-md-7">
                <label class="form-label">Buscar por nombre</label>
                <input type="text" name="search" class="form-control" value="<?= e($search) ?>" placeholder="Ej. Naruto Uzumaki">
            </div>
            <div class="col-md-3">
                <div class="form-check mt-4">
                    <input class="form-check-input" type="checkbox" value="1" id="include_deleted" name="include_deleted" <?= $includeDeleted ? 'checked' : '' ?>>
                    <label class="form-check-label" for="include_deleted">Ver eliminados</label>
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Filtrar</button>
            </div>
        </form>
    </div>
</section>

<?php if (count($characters) === 0): ?>
    <section class="surface-card p-5 text-center bg-white">
        <h3 class="h4 mb-2">No hay personajes para mostrar</h3>
        <p class="text-secondary mb-0">Importa personajes desde Dattebayo para cargarlos en el CRUD local.</p>
    </section>
<?php else: ?>
    <section class="row g-4">
        <?php foreach ($characters as $character): ?>
            <div class="col-md-6 col-xl-4">
                <article class="card character-card surface-card h-100">
                    <img src="<?= e(firstCharacterImage($character)) ?>" alt="<?= e($character['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge rounded-pill badge-soft"><?= e(characterClan($character)) ?></span>
                            <span class="badge rounded-pill <?= $character['origin_source'] === 'dattebayo' ? 'badge-source' : 'badge-local' ?>">
                                <?= e(ucfirst($character['origin_source'])) ?>
                            </span>
                            <?php if ($character['deleted_at']): ?>
                                <span class="badge rounded-pill text-bg-secondary">Eliminado</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="h4 mb-1"><?= e($character['name']) ?></h3>
                        <p class="text-secondary mb-3"><?= e(characterClassification($character)) ?></p>
                        <div class="small text-secondary mb-3">
                            <div>Jutsus: <?= count($character['jutsu']) ?></div>
                            <div>Actualizado: <?= e(formatDateTime($character['updated_at'])) ?></div>
                        </div>
                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a class="btn btn-dark btn-sm" href="<?= e(appUrl('character_show.php?id=' . $character['id'])) ?>">Ver</a>
                            <form action="<?= e(appUrl('actions/delete_character.php')) ?>" method="post" onsubmit="return confirm('Deseas eliminar este personaje del CRUD local?');">
                                <input type="hidden" name="id" value="<?= e((string) $character['id']) ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<script>
const syncForm = document.getElementById('sync-form');

if (syncForm) {
    syncForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        const submitButton = document.getElementById('sync-submit');
        const status = document.getElementById('sync-status');
        const payloadInput = document.getElementById('characters-payload');
        const formData = new FormData(syncForm);
        const name = (formData.get('name') || '').toString().trim();
        const page = (formData.get('page') || '1').toString();
        const limit = (formData.get('limit') || '12').toString();
        const url = new URL('https://dattebayo-api.onrender.com/characters');

        if (name !== '') {
            url.searchParams.set('name', name);
        }

        url.searchParams.set('page', page);
        url.searchParams.set('limit', limit);

        submitButton.disabled = true;
        submitButton.textContent = 'Importando...';
        status.textContent = 'Consultando la API de Dattebayo desde el navegador...';

        try {
            const response = await fetch(url.toString(), {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('La API respondio con estado ' + response.status + '.');
            }

            const data = await response.json();

            if (!Array.isArray(data.characters)) {
                throw new Error('La API devolvio un formato inesperado.');
            }

            payloadInput.value = JSON.stringify(data);
            status.textContent = 'Guardando personajes en la base de datos local...';
            syncForm.submit();
        } catch (error) {
            status.textContent = 'No fue posible consultar la API de Dattebayo desde el navegador.';
            alert(error.message || 'No fue posible importar personajes.');
            submitButton.disabled = false;
            submitButton.textContent = 'Importar personajes al CRUD';
        }
    });
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
