<?php

declare(strict_types=1);

$title = (string) ($pageTitle ?? 'SplitIt');
?>
<!doctype html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <script>
        (function () {
            const storageKey = 'theme';
            let theme = null;
            try {
                const saved = localStorage.getItem(storageKey);
                if (saved === 'light' || saved === 'dark') {
                    theme = saved;
                }
            } catch (e) {}

            if (!theme) {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
    <link rel="stylesheet" href="/assets/css/theme.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <script src="/assets/js/theme.js" defer></script>
</head>
<body>
    <a class="skip-link" href="#main-content">Przejdź do treści</a>
    <header class="site-header">
        <div class="site-header__inner">
            <a class="site-brand" href="/">SplitIt</a>
            <?php require __DIR__ . '/nav.html.php'; ?>
        </div>
    </header>
    <main id="main-content" class="container">
