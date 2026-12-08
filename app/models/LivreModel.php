<?php
namespace app\models;

class LivreModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getAll()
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
                ORDER BY livre.titre ASC";

        return $this->db->fetchAll($sql);
    }
}
