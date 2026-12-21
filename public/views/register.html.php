<?php

declare(strict_types=1);

require __DIR__ . '/partials/header.html.php';
?>
<section class="card auth-card">
    <h1>Rejestracja</h1>
    <p>Załóż konto w SplitIt, aby dzielić wydatki ze znajomymi.</p>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="status">
            Konto zostało utworzone! Możesz się zalogować.
        </div>
    <?php endif; ?>

    <?php if (($errors ?? []) !== []): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/register" novalidate>
        <input
            type="hidden"
            name="csrfToken"
            value="<?= htmlspecialchars((string) $csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="form-group">
            <label for="name">Imię / nazwa</label>
            <input
                id="name"
                name="name"
                type="text"
                required
                minlength="2"
                maxlength="120"
                autocomplete="name"
                value="<?= htmlspecialchars((string) ($name ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div class="form-group">
            <label for="email">Adres e-mail</label>
            <input
                id="email"
                name="email"
                type="email"
                required
                autocomplete="email"
                value="<?= htmlspecialchars((string) ($email ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div class="form-group">
            <label for="password">Hasło (min. 8 znaków)</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        <div class="form-group">
            <label for="passwordConfirm">Powtórz hasło</label>
            <input
                id="passwordConfirm"
                name="passwordConfirm"
                type="password"
                required
                minlength="8"
                autocomplete="new-password"
            >
        </div>

        <button class="btn btn-primary" type="submit">Utwórz konto</button>
    </form>
</section>
<?php require __DIR__ . '/partials/footer.html.php'; ?>
