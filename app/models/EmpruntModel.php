<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class EmpruntModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getLivre(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, titre, isbn, quantite_disponible, image FROM livre WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $userId, int $bookId, string $datePrevue): array
    {
        $stmt = $this->db->prepare("SELECT id FROM emprunt WHERE id_utilisateur=? AND id_livre=? AND statut IN ('EN_ATTENTE','EMPRUNTÉ') AND date_retour IS NULL");
        $stmt->execute([$userId, $bookId]);
        if ($stmt->fetch()) return ['succes' => false, 'erreur' => 'Une demande ou un emprunt existe déjà pour ce livre.'];

        $livre = $this->getLivre($bookId);
        if (!$livre || (int)$livre['quantite_disponible'] <= 0) return ['succes' => false, 'erreur' => 'Ce livre n’est plus disponible.'];

        $stmt = $this->db->prepare("INSERT INTO emprunt (id_utilisateur,id_livre,date_retour_prevue,statut,date_demande) VALUES (?,?,?,?,CURRENT_TIMESTAMP)");
        $stmt->execute([$userId, $bookId, $datePrevue, 'EN_ATTENTE']);
        return ['succes' => true];
    }

    public function allRequests(): array
    {
        return $this->db->query("SELECT e.*,u.nom,u.prenom,l.titre FROM emprunt e JOIN utilisateur u ON u.id=e.id_utilisateur JOIN livre l ON l.id=e.id_livre ORDER BY e.date_demande DESC,e.id DESC")->fetchAll();
    }

    public function validateRequest(int $empruntId): array
    {
        $stmt=$this->db->prepare("SELECT e.*,l.quantite_disponible FROM emprunt e JOIN livre l ON l.id=e.id_livre WHERE e.id=? AND e.statut='EN_ATTENTE'");
        $stmt->execute([$empruntId]);
        $row=$stmt->fetch();
        if(!$row) return ['succes'=>false,'erreur'=>'Demande introuvable ou déjà traitée.'];
        if((int)$row['quantite_disponible']<=0) return ['succes'=>false,'erreur'=>'Aucun exemplaire disponible.'];

        $this->db->beginTransaction();
        try {
            $this->db->prepare("UPDATE emprunt SET statut='EMPRUNTÉ',date_emprunt=DATE('now'),date_validation=CURRENT_TIMESTAMP WHERE id=?")->execute([$empruntId]);
            $this->db->prepare("UPDATE livre SET quantite_disponible=quantite_disponible-1 WHERE id=? AND quantite_disponible>0")->execute([(int)$row['id_livre']]);
            $this->db->commit();
            return ['succes'=>true];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return ['succes'=>false,'erreur'=>'Impossible de valider la demande.'];
        }
    }

    public function refuseRequest(int $empruntId): array
    {
        $stmt = $this->db->prepare("UPDATE emprunt SET statut='REFUSÉ', date_validation=CURRENT_TIMESTAMP WHERE id=? AND statut='EN_ATTENTE'");
        $stmt->execute([$empruntId]);
        return ['succes' => $stmt->rowCount() > 0];
    }

    public function returnBook(int $empruntId): array
    {
        $stmt=$this->db->prepare("SELECT id_livre FROM emprunt WHERE id=? AND statut='EMPRUNTÉ' AND date_retour IS NULL");
        $stmt->execute([$empruntId]);
        $row=$stmt->fetch();
        if(!$row) return ['succes'=>false,'erreur'=>'Emprunt introuvable ou déjà retourné.'];

        $this->db->beginTransaction();
        try {
            $this->db->prepare("UPDATE emprunt SET date_retour=DATE('now'),statut='RETOURNÉ' WHERE id=?")->execute([$empruntId]);
            $this->db->prepare("UPDATE livre SET quantite_disponible=MIN(quantite_totale,quantite_disponible+1) WHERE id=?")->execute([(int)$row['id_livre']]);
            $this->db->commit();
            return ['succes'=>true];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            return ['succes'=>false,'erreur'=>'Impossible d’enregistrer le retour.'];
        }
    }

    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT e.*, l.titre, l.image FROM emprunt e JOIN livre l ON l.id = e.id_livre WHERE e.id_utilisateur = ? ORDER BY e.date_emprunt DESC, e.id DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
