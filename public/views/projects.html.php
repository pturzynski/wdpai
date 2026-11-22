<?php

declare(strict_types=1);

require __DIR__ . '/partials/header.html.php';
?>
<section class="card">
    <h1>Lista projektów</h1>
    <form class="search-form" method="get" action="/projects">
        <div class="search-form__field">
            <label for="q">Szukaj</label>
            <input
                id="q"
                name="q"
                type="search"
                value="<?= htmlspecialchars((string) ($searchQuery ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                placeholder="Wpisz frazę..."
            >
        </div>
        <button class="btn btn-primary" type="submit">Filtruj</button>
    </form>

    <?php if (!empty($searchQuery)): ?>
        <p>Wyniki dla zapytania: <strong><?= htmlspecialchars((string) $searchQuery, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>

    <?php if (!empty($statusFilter)): ?>
        <p>Filtr statusu: <strong><?= htmlspecialchars((string) $statusFilter, ENT_QUOTES, 'UTF-8') ?></strong></p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
