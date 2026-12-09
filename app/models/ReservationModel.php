<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class ReservationModel
{
    public function __construct(private PDO $db) {}

    public function getLivre(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, titre, isbn, quantite_disponible FROM livre WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $userId, int $bookId): array
    {
        $stmt = $this->db->prepare("SELECT id FROM reservation r JOIN statut s ON s.id=r.id_statut WHERE r.id_utilisateur=? AND r.id_livre=? AND s.libelle='EN_ATTENTE'");
        $stmt->execute([$userId, $bookId]);
        if ($stmt->fetch()) return ['succes' => false, 'erreur' => 'Vous avez déjà une réservation en attente pour ce livre.'];

        $status = $this->db->query("SELECT id FROM statut WHERE libelle='EN_ATTENTE'")->fetch();
        if (!$status) return ['succes' => false, 'erreur' => 'Le statut de réservation est indisponible.'];

        $stmt = $this->db->prepare('INSERT INTO reservation (id_utilisateur,id_livre,id_statut) VALUES (?,?,?)');
        $stmt->execute([$userId, $bookId, (int)$status['id']]);
        return ['succes' => true];
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT r.*,l.titre,s.libelle AS statut FROM reservation r JOIN livre l ON l.id=r.id_livre JOIN statut s ON s.id=r.id_statut WHERE r.id_utilisateur=? ORDER BY r.date_reservation DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
