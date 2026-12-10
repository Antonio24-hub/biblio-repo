<?php
declare(strict_types=1);

namespace app\metier;

use Flight;

class AdministrationMetier
{
    private $db;

    public function __construct()
    {
        $this->db = Flight::db();
    }

    // Récupérer les statistiques
    public function getStatistiques(): array
    {
        return [
            'livres' => (int)$this->db->query(
                'SELECT COUNT(*) FROM livre'
            )->fetchColumn(),

            'utilisateurs' => (int)$this->db->query(
                'SELECT COUNT(*) FROM utilisateur'
            )->fetchColumn(),

            'emprunts_attente' => (int)$this->db->query(
                "SELECT COUNT(*) FROM emprunt WHERE statut='EN_ATTENTE'"
            )->fetchColumn(),

            'emprunts_cours' => (int)$this->db->query(
                "SELECT COUNT(*) FROM emprunt WHERE statut='EMPRUNTÉ'"
            )->fetchColumn(),

            'reservations' => (int)$this->db->query(
                "SELECT COUNT(*) FROM reservation r
                 JOIN statut s ON s.id = r.id_statut
                 WHERE s.libelle = 'EN_ATTENTE'"
            )->fetchColumn()
        ];
    }

    // Récupérer les règles
    public function getRegles(): array
    {
        return $this->db->query(
            'SELECT cle, valeur FROM regle ORDER BY cle'
        )->fetchAll();
    }

    // Modifier les règles
    public function updateRegles(array $data): bool
    {
        $allowed = [
            'duree_emprunt_jours',
            'limite_emprunts_utilisateur',
            'reservation_active_jours'
        ];

        $validated = [];
        foreach ($allowed as $cle) {
            $valeur = trim((string)($data[$cle] ?? ''));
            if (
                filter_var($valeur, FILTER_VALIDATE_INT) === false
                || (int)$valeur < 1
            ) {
                return false;
            }
            $validated[$cle] = $valeur;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO regle(cle, valeur)
             VALUES(?, ?)
             ON CONFLICT(cle)
             DO UPDATE SET valeur = excluded.valeur'
        );

        $this->db->beginTransaction();
        try {
            foreach ($validated as $cle => $valeur) {
            $stmt->execute([$cle, $valeur]);
            }
            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $exception;
        }

        return true;
    }
}
