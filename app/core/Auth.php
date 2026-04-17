<?php

declare(strict_types=1);

final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['auth_user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $u = self::user();
        if (!$u) return null;
        return (int)$u['id'];
    }

    public static function roles(): array
    {
        $u = self::user();
        if (!$u) return [];
        return $u['roles'] ?? [];
    }

    public static function hasRole(string $role): bool
    {
        return in_array($role, self::roles(), true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect(url('index.php?r=auth/login'));
        }
    }

    public static function requireAnyRole(array $roles): void
    {
        self::requireLogin();
        foreach ($roles as $r) {
            if (self::hasRole((string)$r)) return;
        }
        http_response_code(403);
        echo "Forbidden";
        exit;
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = DB::one('SELECT id, email, password_hash, full_name, is_active FROM users WHERE email = ? LIMIT 1', [$email]);
        if (!$user) return false;
        if ((int)$user['is_active'] !== 1) return false;
        if (!password_verify($password, (string)$user['password_hash'])) return false;

        $roleRows = DB::select('
            SELECT r.name
            FROM user_roles ur
            JOIN roles r ON r.id = ur.role_id
            WHERE ur.user_id = ?
        ', [(int)$user['id']]);
        $roles = [];
        foreach ($roleRows as $row) {
            $roles[] = (string)$row['name'];
        }

        $_SESSION['auth_user'] = [
            'id' => (int)$user['id'],
            'email' => (string)$user['email'],
            'full_name' => (string)$user['full_name'],
            'roles' => $roles,
        ];
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['auth_user']);
    }
}

