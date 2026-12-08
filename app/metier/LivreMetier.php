<?php
namespace app\metier;
use app\models\LivreModel;
use Flight;

class LivreMetier
{
    private $livreModel;

    public function __construct($livreModel)
    {
        $this->livreModel = $livreModel;
    }

    public function creerLivre($donnees)
    {
        $erreurs = [];

        $titre = trim($donnees['titre'] ?? '');
        $isbn = trim($donnees['isbn'] ?? '');
        $annee = trim($donnees['annee_publication'] ?? '');
        $quantite = trim($donnees['quantite_totale'] ?? '');

        $idCategorie = filter_var(
            $donnees['id_categorie'] ?? null,
            FILTER_VALIDATE_INT
        );

        // Validation du titre
        if ($titre === '') {
            $erreurs['titre'] = "Le titre est obligatoire.";
        }

        // Validation de l'année
        if ($annee !== '' &&
            (!ctype_digit($annee) || (int)$annee <= 0)) {
            $erreurs['annee_publication'] =
                "L'année doit être un entier positif.";
        }

        // Validation de la quantité
        if ($quantite === '' ||
            !ctype_digit($quantite) ||
            (int)$quantite <= 0) {
            $erreurs['quantite_totale'] =
                "La quantité doit être supérieure à zéro.";
        }

        // Validation de la catégorie
        $categories = $this->livreModel->getCategories();
        $categorieExiste = false;

        foreach ($categories as $categorie) {
            if ($categorie['id'] == $idCategorie) {
                $categorieExiste = true;
                break;
            }
        }

        if (!$categorieExiste) {
            $erreurs['id_categorie'] =
                "Veuillez choisir une catégorie valide.";
        }

        // S'il existe des erreurs, on arrête le traitement
        if (!empty($erreurs)) {
            return [
                'succes' => false,
                'erreurs' => $erreurs
            ];
        }

        // Préparation des données
        $livre = [
            'titre' => $titre,
            'isbn' => $isbn !== '' ? $isbn : null,
            'annee_publication' => $annee !== ''
                ? (int)$annee : null,
            'quantite_totale' => (int)$quantite,
            'quantite_disponible' => (int)$quantite,
            'id_categorie' => (int)$idCategorie
        ];

        $this->livreModel->ajouter($livre);

        return [
            'succes' => true,
            'erreurs' => []
        ];
    }
}