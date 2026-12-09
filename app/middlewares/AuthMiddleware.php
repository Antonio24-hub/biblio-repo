<?php

declare(strict_types=1);

namespace app\middlewares;

use flight\Engine;

class AuthMiddleware
{
    public function __construct(private Engine $app)
    {
    }

    public function before(array $params): void
    {
        if (!isset($_SESSION['utilisateur'])) {
            $this->app->redirect('/auth/connexion');
        }
    }
}

class RoleMiddleware
{
    public function __construct(private Engine $app)
    {
    }

    public function before(array $params): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        $allowed = $params;

        if (!in_array($role, $allowed, true)) {
            $this->app->response()->status(403);
            $this->app->render('errors/403', ['role' => $role]);
        }
    }
}
