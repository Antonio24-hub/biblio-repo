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
        $this->requireGestionnaire();
        $categories = $this->livreModel->getCategories();

        Flight::render('livres/creation_livre.php', [
            'categories' => $categories,
            'erreurs' => [],
            'ancien' => []
        ]);
    }

    public function ajouter()
    {
        $this->requireGestionnaire();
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

    public function modifierForm($id)
    {
        $this->requireGestionnaire();
        $livre = $this->livreModel->find((int)$id);
        if (!$livre) Flight::halt(404, 'Livre introuvable');
        Flight::render('livres/modification_livre.php', [
            'livre' => $livre,
            'categories' => $this->livreModel->getCategories(),
            'erreurs' => []
        ]);
    }

    public function modifier($id)
    {
        $this->requireGestionnaire();
        $data = Flight::request()->data->getData();
        $livre = array_merge($data, ['id' => (int)$id]);
        $erreurs = [];
        if (trim((string)($data['titre'] ?? '')) === '') $erreurs['titre'] = 'Le titre est obligatoire.';
        $total = filter_var($data['quantite_totale'] ?? null, FILTER_VALIDATE_INT);
        $disponible = filter_var($data['quantite_disponible'] ?? null, FILTER_VALIDATE_INT);
        if ($total === false || (int)$total < 0) $erreurs['quantite_totale'] = 'Quantité totale invalide.';
        if ($disponible === false || (int)$disponible < 0 || (int)$disponible > (int)$total) $erreurs['quantite_disponible'] = 'Quantité disponible invalide.';
        if ($erreurs) {
            Flight::render('livres/modification_livre.php', ['livre'=>$livre,'categories'=>$this->livreModel->getCategories(),'erreurs'=>$erreurs]);
            return;
        }
        $this->livreModel->modifier((int)$id, [
            'titre'=>trim($data['titre']), 'isbn'=>trim($data['isbn'] ?? '') ?: null,
            'annee_publication'=>($data['annee_publication'] !== '' ? (int)$data['annee_publication'] : null),
            'quantite_totale'=>(int)$total, 'quantite_disponible'=>(int)$disponible,
            'id_categorie'=>(int)$data['id_categorie'], 'image'=>trim($data['image'] ?? '') ?: null
        ]);
        Flight::redirect('/livres?success=1');
    }

    private function requireGestionnaire()
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'GESTIONNAIRE') {
            Flight::halt(403, 'Ajout et modification réservés aux gestionnaires.');
        }
    }

    public function liste()
    {
        $limite = 4;

        // Récupérer les filtres
        $recherche = trim($_GET['q'] ?? '');
        $categorie = $_GET['categorie'] ?? '';
        $disponibilite = $_GET['disponibilite'] ?? '';

        // Vérifier la catégorie
        if (!ctype_digit((string) $categorie)) {
            $categorie = '';
        }

        // Vérifier la disponibilité
        if (!in_array($disponibilite, ['disponible', 'indisponible', ''])) {
            $disponibilite = '';
        }

        // Récupérer le numéro de page
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

        if ($page < 1) {
            $page = 1;
        }

        // Compter les livres selon les filtres
        $totalLivres = $this->livreModel->getTotal(
            $recherche,
            $categorie,
            $disponibilite
        );

        // Calculer le nombre total de pages
        $totalPages = (int) ceil($totalLivres / $limite);

        // Éviter une page inexistante
        if ($totalPages > 0 && $page > $totalPages) {
            $page = $totalPages;
        }

        // Calculer la position de départ
        $debut = ($page - 1) * $limite;

        // Récupérer les livres filtrés
        $livres = $this->livreModel->getAllPaginated(
            $limite,
            $debut,
            $recherche,
            $categorie,
            $disponibilite
        );

        // Envoyer les données à la vue
        Flight::render('livres/liste_livre.php', [
            'livres' => $livres,
            'page' => $page,
            'totalPages' => $totalPages,
            'totalLivres' => $totalLivres,
            'categories' => $this->livreModel->getCategories(),
            'recherche' => $recherche,
            'categorieSelectionnee' => $categorie,
            'disponibiliteSelectionnee' => $disponibilite
        ]);
    }
}
