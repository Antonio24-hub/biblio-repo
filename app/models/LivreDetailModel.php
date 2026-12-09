<?php

namespace app\models;

class LivreDetailModel
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    // Récupérer les informations détaillées du livre
    public function getDetail($id)
    {
        $sql = "SELECT
                    l.id,
                    l.titre,
                    l.image,
                    l.isbn,
                    l.annee_publication,
                    l.quantite_totale,
                    l.quantite_disponible,

                    c.nom AS categorie,

                    GROUP_CONCAT(
                        TRIM(
                            COALESCE(a.prenom, '') || ' ' || a.nom
                        )
                    ) AS auteurs,

                    d.description,
                    d.informations_complementaires,

                    dl.statut AS statut_disponibilite,
                    dl.remarque

                FROM livre l

                INNER JOIN categorie c
                    ON c.id = l.id_categorie

                LEFT JOIN livre_auteur la
                    ON la.id_livre = l.id

                LEFT JOIN auteur a
                    ON a.id = la.id_auteur

                LEFT JOIN livre_detail d
                    ON d.id_livre = l.id

                LEFT JOIN disponibilite_livre dl
                    ON dl.id_livre = l.id

                WHERE l.id = ?

                GROUP BY l.id";

        $resultats = $this->db->fetchAll($sql, [$id]);

        return $resultats[0] ?? null;
    }


    // Récupérer l'historique des emprunts du livre
    public function getEmprunts($id)
    {
        $sql = "SELECT
                    date_emprunt,
                    date_retour_prevue,
                    date_retour,

                    CASE
                        WHEN date_retour IS NULL THEN 'En cours'
                        ELSE 'Retourné'
                    END AS statut

                FROM emprunt

                WHERE id_livre = ?

                ORDER BY date_emprunt DESC";

        return $this->db->fetchAll($sql, [$id]);
    }
}
