<?php
namespace app\models;

class LivreModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }



      // Compter le nombre total de livres
    public function getTotal()
    {
        $sql = "SELECT COUNT(*) AS total FROM livre";

        $resultat = $this->db->fetchAll($sql);

        return (int) $resultat[0]['total'];
    }
    
    public function getAllPaginated($limite, $debut)
    {
        $sql = "SELECT
                    livre.id,
                    livre.titre,
                    livre.isbn,
                    livre.annee_publication,
                    livre.quantite_totale,
                    livre.quantite_disponible,
                    categorie.nom AS categorie
                FROM livre
                INNER JOIN categorie
                    ON livre.id_categorie = categorie.id
                ORDER BY livre.titre ASC
                  LIMIT ? OFFSET ?";

        return $this->db->fetchAll($sql, [$limite, $debut]);
    }
}
