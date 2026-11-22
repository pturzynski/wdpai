<?php

declare(strict_types=1);

require __DIR__ . '/partials/header.html.php';
?>
<section class="card">
    <h1>Projekt #<?= htmlspecialchars((string) $projectId, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Szczegóły wybranego rekordu przekazanego przez parametr ścieżki URL.</p>
    <a class="btn btn-outline" href="/projects">Wróć do listy</a>
</section>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
