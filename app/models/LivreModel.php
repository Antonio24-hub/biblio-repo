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

    public function find(int $id)
    {
        $sql = 'SELECT * FROM livre WHERE id = ?';
        $resultats = $this->db->fetchAll($sql, [$id]);
        return $resultats[0] ?? null;
    }

    public function modifier(int $id, array $data): bool
    {
        $sql = 'UPDATE livre SET titre=?, isbn=?, annee_publication=?, quantite_totale=?, quantite_disponible=?, id_categorie=?, image=? WHERE id=?';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['titre'], $data['isbn'], $data['annee_publication'],
            (int)$data['quantite_totale'], (int)$data['quantite_disponible'],
            (int)$data['id_categorie'], $data['image'] ?? null, $id
        ]);
    }

    public function getCategories()
    {
        $sql = "SELECT id, nom FROM categorie ORDER BY nom ASC";

        return $this->db->fetchAll($sql);
    }

    // Construire les conditions des filtres
    private function construireFiltres($recherche, $categorie, $disponibilite)
    {
        $conditions = [];
        $parametres = [];

        // Recherche par titre ou auteur
        if ($recherche !== '') {
            $conditions[] = "(
                livre.titre LIKE ?
                OR EXISTS (
                    SELECT 1
                    FROM livre_auteur
                    INNER JOIN auteur
                        ON auteur.id = livre_auteur.id_auteur
                    WHERE livre_auteur.id_livre = livre.id
                    AND auteur.nom LIKE ?
                )
            )";

            $parametres[] = '%' . $recherche . '%';
            $parametres[] = '%' . $recherche . '%';
        }

        // Filtre par catégorie
        if ($categorie !== '') {
            $conditions[] = "livre.id_categorie = ?";
            $parametres[] = $categorie;
        }

        // Filtre par disponibilité
        if ($disponibilite === 'disponible') {
            $conditions[] = "livre.quantite_disponible > 0";
        } elseif ($disponibilite === 'indisponible') {
            $conditions[] = "livre.quantite_disponible = 0";
        }

        $where = '';

        if (!empty($conditions)) {
            $where = ' WHERE ' . implode(' AND ', $conditions);
        }

        return [$where, $parametres];
    }

    // Compter le nombre de livres selon les filtres
    public function getTotal($recherche = '', $categorie = '', $disponibilite = '')
    {
        list($where, $parametres) = $this->construireFiltres(
            $recherche,
            $categorie,
            $disponibilite
        );

        $sql = "SELECT COUNT(*) AS total FROM livre" . $where;

        $resultat = $this->db->fetchAll($sql, $parametres);

        return (int) $resultat[0]['total'];
    }

    // Récupérer les livres avec pagination et filtres
    public function getAllPaginated(
        $limite,
        $debut,
        $recherche = '',
        $categorie = '',
        $disponibilite = ''
    ) {
        list($where, $parametres) = $this->construireFiltres(
            $recherche,
            $categorie,
            $disponibilite
        );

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
                    ON livre_auteur.id_auteur = auteur.id"
                . $where .
                " GROUP BY livre.id
                  ORDER BY livre.titre ASC
                  LIMIT ? OFFSET ?";

        $parametres[] = $limite;
        $parametres[] = $debut;

        return $this->db->fetchAll($sql, $parametres);
    }
}
