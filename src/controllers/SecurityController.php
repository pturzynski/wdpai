<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Repository\UserRepository;

final class SecurityController extends AppController
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $database = (new Database())->connect();
        $this->userRepository = new UserRepository($database);
    }

    public function register(): void
    {
        if (!$this->isPost()) {
            $this->render('register', [
                'pageTitle' => 'SplitIt — Rejestracja',
                'csrfToken' => $this->csrfToken(),
                'errors' => [],
                'name' => '',
                'email' => '',
                'success' => false,
            ]);
            return;
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $this->render('error', [
                'pageTitle' => '403 — Błąd bezpieczeństwa',
                'statusCode' => 403,
                'heading' => 'Nieprawidłowy token CSRF',
                'message' => 'Odśwież formularz i spróbuj ponownie.',
            ]);
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['passwordConfirm'] ?? '');

        $errors = [];

        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $errors[] = 'Imię lub nazwa musi mieć od 2 do 120 znaków.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Podaj poprawny adres e-mail.';
        }

        if (strlen($password) < 8) {
            $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
        }

        if ($password !== $passwordConfirm) {
            $errors[] = 'Hasła nie są takie same.';
        }

        if ($errors === [] && $this->userRepository->findByEmail($email) !== null) {
            $errors[] = 'Konto z tym adresem e-mail już istnieje.';
        }

        if ($errors !== []) {
            $this->render('register', [
                'pageTitle' => 'SplitIt — Rejestracja',
                'csrfToken' => $this->csrfToken(),
                'errors' => $errors,
                'name' => $name,
                'email' => $email,
                'success' => false,
            ]);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $this->userRepository->create($name, $email, $passwordHash);

        $this->render('register', [
            'pageTitle' => 'SplitIt — Rejestracja',
            'csrfToken' => $this->csrfToken(),
            'errors' => [],
            'name' => '',
            'email' => '',
            'success' => true,
        ]);
    }
}
