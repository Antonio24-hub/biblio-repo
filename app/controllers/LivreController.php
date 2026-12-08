<?php
namespace app\controllers;

use Flight;
use app\models\LivreModel;
use app\metier\LivreMetier;

class LivreController
{
    private $db;
    private $livreModel;
    private $livreMetier;

    public function __construct()
    {
        $this->db = Flight::db();
        $this->livreModel = new LivreModel($this->db);

        $this->livreMetier = new LivreMetier(
            $this->livreModel
        );
    }

     public function creation()
    {
        $categories = $this->livreModel->getCategories();

        Flight::render('livres/creation_livre.php', [
            'categories' => $categories,
            'erreurs' => [],
            'ancien' => []
        ]);
    }


     public function ajouter()
    {
        $donnees = Flight::request()->data->getData();

        $resultat = $this->livreMetier->creerLivre($donnees);

        if (!$resultat['succes']) {
            Flight::render('livres/creation_livre.php', [
                'categories' => $this->livreModel->getCategories(),
                'erreurs' => $resultat['erreurs'],
                'ancien' => $donnees
            ]);

            return;
        }

        Flight::redirect('/livres');
    }

    public function liste()
    {
        $limite = 5;

        // Récupérer le numéro de page
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

        if ($page < 1) {
            $page = 1;
        }

        // Compter le nombre total de livres
        $totalLivres = $this->livreModel->getTotal();

        // Calculer le nombre total de pages
        $totalPages = (int) ceil($totalLivres / $limite);

        // Éviter de demander une page inexistante
        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        // Calculer la position de départ
        $debut = ($page - 1) * $limite;

        // Récupérer les livres de la page
        $livres = $this->livreModel->getAllPaginated(
            $limite,
            $debut
        );

        // Envoyer les données à la vue
        Flight::render('livres/liste_livre.php', [
            'livres' => $livres,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalLivres' => $totalLivres
        ]);
    }

}
