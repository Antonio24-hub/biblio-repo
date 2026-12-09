<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\UtilisateurModel;
use Flight;

class AuthController
{
    private UtilisateurModel $model;

    public function __construct()
    {
        $this->model = new UtilisateurModel(Flight::db());
    }

    public function registerForm(): void
    {
        if (isset($_SESSION['utilisateur'])) {
            $livreId = (int) ($_GET['livre'] ?? 0);
            Flight::redirect($livreId > 0 ? '/emprunts/creation/' . $livreId : '/livres');
            return;
        }
        $livreId = (int) ($_GET['livre'] ?? 0);
        Flight::render('auth/register', ['erreurs' => [], 'ancien' => [], 'livreId' => $livreId]);
    }

    public function register(): void
    {
        $data = Flight::request()->data->getData();
        $erreurs = $this->validate($data, true);

        if ($this->model->findByEmail((string) ($data['email'] ?? ''))) {
            $erreurs['email'] = 'Cette adresse email est déjà utilisée.';
        }

        if ($erreurs) {
            Flight::render('auth/register', ['erreurs' => $erreurs, 'ancien' => $data, 'livreId' => (int) ($data['livre_id'] ?? 0)]);
            return;
        }

        $roleId = $this->model->getRoleId('UTILISATEUR');
        if ($roleId === null) {
            $this->ensureRoles();
            $roleId = $this->model->getRoleId('UTILISATEUR');
        }

        $id = $this->model->create([
            'nom' => $data['nom'],
            'prenom' => $data['prenom'],
            'email' => $data['email'],
            'mot_de_passe' => $data['mot_de_passe'],
            'id_role' => $roleId,
        ]);

        $_SESSION['utilisateur'] = [
            'id' => $id,
            'nom' => trim($data['nom']),
            'prenom' => trim($data['prenom']),
            'email' => mb_strtolower(trim($data['email'])),
            'role' => 'UTILISATEUR',
        ];
        $livreId = (int) ($data['livre_id'] ?? 0);
        if ($livreId > 0) {
            Flight::redirect('/emprunts/creation/' . $livreId);
        } else {
            Flight::redirect('/livres');
        }
    }

    public function loginForm(): void
    {
        if (isset($_SESSION['utilisateur'])) {
            $livreId = (int) ($_GET['livre'] ?? 0);
            if ($livreId > 0) {
                Flight::redirect('/emprunts/creation/' . $livreId);
            } elseif ($_SESSION['utilisateur']['role'] === 'ADMINISTRATEUR') {
                Flight::redirect('/administration/statistiques');
            } elseif ($_SESSION['utilisateur']['role'] === 'GESTIONNAIRE') {
                Flight::redirect('/emprunts/gestion');
            } else {
                Flight::redirect('/livres');
            }
            return;
        }
        $livreId = (int) ($_GET['livre'] ?? 0);
        Flight::render('auth/connexion', ['erreur' => null, 'ancien' => [], 'livreId' => $livreId]);
    }

    public function login(): void
    {
        $data = Flight::request()->data->getData();
        $email = mb_strtolower(trim((string) ($data['email'] ?? '')));
        $password = (string) ($data['mot_de_passe'] ?? '');
        $user = $this->model->findByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            Flight::render('auth/connexion', [
                'erreur' => 'Email ou mot de passe incorrect.',
                'ancien' => ['email' => $email],
                'livreId' => (int) ($data['livre_id'] ?? 0),
            ]);
            return;
        }

        session_regenerate_id(true);
        $this->model->ensureClient((int) $user['id']);
        $_SESSION['utilisateur'] = [
            'id' => (int) $user['id'],
            'nom' => $user['nom'],
            'prenom' => $user['prenom'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        $livreId = (int) ($data['livre_id'] ?? 0);
        if ($livreId > 0) {
            Flight::redirect('/emprunts/creation/' . $livreId);
        } elseif ($_SESSION['utilisateur']['role'] === 'ADMINISTRATEUR') {
            Flight::redirect('/administration/statistiques');
        } elseif ($_SESSION['utilisateur']['role'] === 'GESTIONNAIRE') {
            Flight::redirect('/emprunts/gestion');
        } else {
            Flight::redirect('/livres');
        }
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        Flight::redirect('/auth/connexion');
    }

    private function validate(array $data, bool $passwordRequired): array
    {
        $erreurs = [];
        if (mb_strlen(trim((string) ($data['nom'] ?? ''))) < 2) {
            $erreurs['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        }
        if (mb_strlen(trim((string) ($data['prenom'] ?? ''))) < 2) {
            $erreurs['prenom'] = 'Le prénom doit contenir au moins 2 caractères.';
        }
        $email = trim((string) ($data['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Adresse email invalide.';
        }
        $password = (string) ($data['mot_de_passe'] ?? '');
        if ($passwordRequired && mb_strlen($password) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        return $erreurs;
    }

    private function ensureRoles(): void
    {
        $db = Flight::db();
        foreach (['ADMINISTRATEUR', 'GESTIONNAIRE', 'UTILISATEUR', 'VISITEUR'] as $role) {
            $stmt = $db->prepare('INSERT OR IGNORE INTO role (nom) VALUES (?)');
            $stmt->execute([$role]);
        }
    }
}
