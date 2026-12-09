<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\CategoryModel;
use Flight;

class CategoryController
{
    private CategoryModel $categories;

    public function __construct()
    {
        $this->categories = new CategoryModel(Flight::db());
    }

    public function index(): void
    {
        Flight::render('categories/liste', ['categories' => $this->categories->all()]);
    }

    public function create(): void
    {
        $this->requireWriteRole();
        $data = Flight::request()->data->getData();
        $name = trim((string) ($data['name'] ?? ''));
        if (mb_strlen($name) < 2) {
            Flight::render('categories/liste', [
                'categories' => $this->categories->all(),
                'erreur' => 'Le nom doit contenir au moins 2 caractères.',
            ]);
            return;
        }
        $this->categories->create($name);
        Flight::redirect('/categories?success=1');
    }

    private function requireWriteRole(): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        if (!in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)) {
            Flight::halt(403, 'Seuls les gestionnaires et administrateurs peuvent modifier les catégories.');
        }
    }
}
