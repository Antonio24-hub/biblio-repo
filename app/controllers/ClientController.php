<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\UtilisateurModel;
use Flight;

class ClientController
{
    private UtilisateurModel $model;

    public function __construct()
    {
        $this->model = new UtilisateurModel(Flight::db());
    }

    public function index(): void
    {
        $this->requireWriteRole();
        Flight::render('clients/liste', ['clients' => $this->model->all()]);
    }

    public function detail($id): void
    {
        $this->requireWriteRole();
        $client = $this->model->findById((int) $id);
        if (!$client) {
            Flight::halt(404, 'Client introuvable');
        }
        Flight::render('clients/detail', ['client' => $client]);
    }

    public function createForm(): void
    {
        $this->requireWriteRole();
        Flight::render('clients/formulaire', [
            'client' => null,
            'roles' => $this->model->roles(),
            'erreurs' => [],
        ]);
    }

    public function create(): void
    {
        $this->requireWriteRole();
        $data = Flight::request()->data->getData();
        $erreurs = $this->validate($data, true);
        if ($this->model->findByEmail((string) ($data['email'] ?? ''))) {
            $erreurs['email'] = 'Cette adresse email est déjà utilisée.';
        }
        if ($erreurs) {
            Flight::render('clients/formulaire', ['client' => $data, 'roles' => $this->model->roles(), 'erreurs' => $erreurs]);
            return;
        }
        $this->model->create($data);
        Flight::redirect('/clients?success=1');
    }

    public function editForm($id): void
    {
        $this->requireWriteRole();
        $client = $this->model->findById((int) $id);
        if (!$client) {
            Flight::halt(404, 'Client introuvable');
        }
        Flight::render('clients/formulaire', ['client' => $client, 'roles' => $this->model->roles(), 'erreurs' => []]);
    }

    public function update($id): void
    {
        $this->requireWriteRole();
        $id = (int) $id;
        $data = Flight::request()->data->getData();
        $erreurs = $this->validate($data, false);
        $existing = $this->model->findByEmail((string) ($data['email'] ?? ''));
        if ($existing && (int) $existing['id'] !== $id) {
            $erreurs['email'] = 'Cette adresse email est déjà utilisée.';
        }
        if ($erreurs) {
            Flight::render('clients/formulaire', ['client' => array_merge($data, ['id' => $id]), 'roles' => $this->model->roles(), 'erreurs' => $erreurs]);
            return;
        }
        $this->model->update($id, $data);
        Flight::redirect('/clients?success=1');
    }

    public function delete($id): void
    {
        $this->requireAdmin();
        $id = (int) $id;
        if ((int) ($_SESSION['utilisateur']['id'] ?? 0) === $id) {
            Flight::halt(403, 'Vous ne pouvez pas supprimer votre propre compte.');
        }
        $this->model->delete($id);
        Flight::redirect('/clients?deleted=1');
    }

    private function requireWriteRole(): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        if (!in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)) {
            Flight::halt(403, 'Gestion des comptes réservée aux gestionnaires et administrateurs.');
        }
    }

    private function requireAdmin(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'ADMINISTRATEUR') {
            Flight::halt(403, 'Suppression réservée aux administrateurs.');
        }
    }

    private function validate(array $data, bool $passwordRequired): array
    {
        $erreurs = [];
        if (mb_strlen(trim((string) ($data['nom'] ?? ''))) < 2) $erreurs['nom'] = 'Minimum 2 caractères.';
        if (mb_strlen(trim((string) ($data['prenom'] ?? ''))) < 2) $erreurs['prenom'] = 'Minimum 2 caractères.';
        if (!filter_var($data['email'] ?? '', FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Adresse email invalide.';
        if ($passwordRequired && mb_strlen((string) ($data['mot_de_passe'] ?? '')) < 8) $erreurs['mot_de_passe'] = 'Minimum 8 caractères.';
        if (empty($data['id_role'])) $erreurs['id_role'] = 'Sélectionnez un rôle.';
        return $erreurs;
    }
}
