<?php

declare(strict_types=1);

final class AuthController
{
    public function loginAction(): void
    {
        if (Auth::check()) {
            redirect(url('index.php?r=dashboard/index'));
        }

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            if ($email === '' || $password === '') {
                $error = 'Email and password are required.';
            } else {
                if (Auth::attempt($email, $password)) {
                    redirect(url('index.php?r=dashboard/index'));
                }
                $error = 'Invalid credentials.';
            }
        }

        View::render('auth/login', [
            'title' => 'Login',
            'error' => $error,
        ]);
    }

    public function logoutAction(): void
    {
        Auth::logout();
        redirect(url('index.php?r=auth/login'));
    }
}

