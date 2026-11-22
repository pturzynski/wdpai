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
    <link rel="stylesheet" href="/assets/css/theme.css">
    <link rel="stylesheet" href="/assets/css/style.css">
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
