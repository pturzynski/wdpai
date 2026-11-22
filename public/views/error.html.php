<?php

declare(strict_types=1);

require __DIR__ . '/partials/header.html.php';
?>
<section class="card">
    <h1><?= htmlspecialchars((string) $statusCode, ENT_QUOTES, 'UTF-8') ?></h1>
    <h2><?= htmlspecialchars((string) $heading, ENT_QUOTES, 'UTF-8') ?></h2>
    <p><?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?></p>
    <a class="btn btn-outline" href="/">Wróć na stronę główną</a>
</section>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
