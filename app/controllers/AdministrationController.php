<?php
declare(strict_types=1);

namespace app\controllers;

use Flight;
use app\metier\AdministrationMetier;

class AdministrationController
{
    private AdministrationMetier $metier;

    public function __construct()
    {
        $this->metier = new AdministrationMetier();
    }

    // Afficher les statistiques
    public function statistiques(): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;

        if (!in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)) {
            Flight::halt(
                403,
                'Statistiques réservées au gestionnaire et à l’administrateur.'
            );
        }

        $stats = $this->metier->getStatistiques();

        Flight::render('administration/statistiques', [
            'stats' => $stats
        ]);
    }

    // Afficher les règles
    public function regles(): void
    {
        $this->requireAdmin();

        $regles = $this->metier->getRegles();

        Flight::render('administration/regles', [
            'regles' => $regles
        ]);
    }

    // Modifier les règles
    public function updateRegles(): void
    {
        $this->requireAdmin();

        $data = Flight::request()->data->getData();

        if (!$this->metier->updateRegles($data)) {
            Flight::halt(
                422,
                'Chaque règle doit être un entier positif.'
            );
        }

        Flight::redirect('/administration/regles?success=1');
    }

    // Vérifier si l'utilisateur est administrateur
    private function requireAdmin(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'ADMINISTRATEUR') {
            Flight::halt(
                403,
                'Configuration réservée aux administrateurs.'
            );
        }
    }
}
