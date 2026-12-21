<?php

declare(strict_types=1);

$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<nav class="site-nav" aria-label="Nawigacja główna">
    <ul class="site-nav__list">
        <li>
            <a href="/" class="site-nav__link<?= $currentPath === '/' ? ' is-active' : '' ?>"<?= $currentPath === '/' ? ' aria-current="page"' : '' ?>>
                Start
            </a>
        </li>
        <li>
            <a href="/projects" class="site-nav__link<?= str_starts_with($currentPath, '/projects') ? ' is-active' : '' ?>"<?= str_starts_with($currentPath, '/projects') ? ' aria-current="page"' : '' ?>>
                Projekty
            </a>
        </li>
        <li>
            <a href="/register" class="site-nav__link<?= $currentPath === '/register' ? ' is-active' : '' ?>"<?= $currentPath === '/register' ? ' aria-current="page"' : '' ?>>
                Rejestracja
            </a>
        </li>
    </ul>
    <button
        type="button"
        class="btn btn-outline theme-toggle"
        data-theme-toggle
        aria-label="Przełącz motyw jasny lub ciemny"
        aria-pressed="false"
    >
        Motyw
    </button>
</nav>
