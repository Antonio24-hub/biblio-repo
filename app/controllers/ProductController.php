<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\CategoryModel;
use app\models\ProductModel;
use Flight;

class ProductController
{
    private ProductModel $products;
    private CategoryModel $categories;

    public function __construct()
    {
        $db = Flight::db();
        $this->products = new ProductModel($db);
        $this->categories = new CategoryModel($db);
    }

    public function index(): void
    {
        Flight::render('produits/liste', ['products' => $this->products->all()]);
    }

    public function detail($id): void
    {
        $product = $this->products->find((int) $id);
        if (!$product) {
            Flight::halt(404, 'Produit introuvable');
        }
        Flight::render('produits/detail', ['product' => $product]);
    }

    public function createForm(): void
    {
        $this->requireWriteRole();
        Flight::render('produits/formulaire', [
            'product' => null,
            'categories' => $this->categories->all(),
            'erreurs' => [],
        ]);
    }

    public function create(): void
    {
        $this->requireWriteRole();
        $data = Flight::request()->data->getData();
        $erreurs = $this->validate($data);
        if ($erreurs) {
            Flight::render('produits/formulaire', [
                'product' => $data,
                'categories' => $this->categories->all(),
                'erreurs' => $erreurs,
            ]);
            return;
        }
        $this->products->create($data);
        Flight::redirect('/produits?success=1');
    }

    public function editForm($id): void
    {
        $this->requireWriteRole();
        $product = $this->products->find((int) $id);
        if (!$product) {
            Flight::halt(404, 'Produit introuvable');
        }
        Flight::render('produits/formulaire', [
            'product' => $product,
            'categories' => $this->categories->all(),
            'erreurs' => [],
        ]);
    }

    public function update($id): void
    {
        $this->requireWriteRole();
        $data = Flight::request()->data->getData();
        $erreurs = $this->validate($data);
        if ($erreurs) {
            Flight::render('produits/formulaire', [
                'product' => array_merge($data, ['id' => (int) $id]),
                'categories' => $this->categories->all(),
                'erreurs' => $erreurs,
            ]);
            return;
        }
        $this->products->update((int) $id, $data);
        Flight::redirect('/produits?success=1');
    }

    public function delete($id): void
    {
        $this->requireAdmin();
        $this->products->delete((int) $id);
        Flight::redirect('/produits?deleted=1');
    }

    private function requireWriteRole(): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        if (!in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)) {
            Flight::halt(403, 'Seuls les gestionnaires et administrateurs peuvent modifier les produits.');
        }
    }

    private function requireAdmin(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'ADMINISTRATEUR') {
            Flight::halt(403, 'Suppression réservée aux administrateurs.');
        }
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (mb_strlen(trim((string) ($data['name'] ?? ''))) < 2) {
            $errors['name'] = 'Le nom doit contenir au moins 2 caractères.';
        }
        if (!isset($data['price']) || !is_numeric($data['price']) || (float) $data['price'] < 0) {
            $errors['price'] = 'Le prix doit être un nombre positif.';
        }
        if (!isset($data['stock']) || filter_var($data['stock'], FILTER_VALIDATE_INT) === false || (int) $data['stock'] < 0) {
            $errors['stock'] = 'Le stock doit être un entier positif ou nul.';
        }
        if (empty($data['category_id']) || !$this->categories->find((int) $data['category_id'])) {
            $errors['category_id'] = 'Veuillez choisir une catégorie valide.';
        }
        return $errors;
    }
}
