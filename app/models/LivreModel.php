<?php
namespace app\models;

class LivreModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function ajouter($donnees)
    {
        $sql = "INSERT INTO livre (
                    titre,
                    isbn,
                    annee_publication,
                    quantite_totale,
                    quantite_disponible,
                    id_categorie,
                    image
                ) VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            $donnees['titre'],
            $donnees['isbn'],
            $donnees['annee_publication'],
            $donnees['quantite_totale'],
            $donnees['quantite_disponible'],
            $donnees['id_categorie'],
            $donnees['image'] ?? null
        ]);

        return true;
    }

    public function getCategories()
    {
        $sql = "SELECT id, nom FROM categorie ORDER BY nom ASC";

        return $this->db->fetchAll($sql);
    }

    // Compter le nombre total de livres
    public function getTotal()
    {
        $sql = "SELECT COUNT(*) AS total FROM livre";

        $resultat = $this->db->fetchAll($sql);

        return (int) $resultat[0]['total'];
    }

    // Récupérer les livres pour le catalogue
    public function getAllPaginated($limite, $debut)
    {
        $sql = "SELECT
                    livre.id,
                    livre.titre,
                    livre.isbn,
                    livre.annee_publication,
                    livre.quantite_totale,
                    livre.quantite_disponible,
                    livre.image,
                    categorie.nom AS categorie,
                    GROUP_CONCAT(auteur.nom, ', ') AS auteurs
                FROM livre
                INNER JOIN categorie
                    ON livre.id_categorie = categorie.id
                LEFT JOIN livre_auteur
                    ON livre.id = livre_auteur.id_livre
                LEFT JOIN auteur
                    ON livre_auteur.id_auteur = auteur.id
                GROUP BY livre.id
                ORDER BY livre.titre ASC
                LIMIT ? OFFSET ?";

        return $this->db->fetchAll($sql, [$limite, $debut]);
    }
}
