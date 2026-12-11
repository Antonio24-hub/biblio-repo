<?php

declare(strict_types=1);

namespace app\models;

use PDO;

class UtilisateurModel
{
    public function __construct(private PDO $db)
    {
    }

    public function getDb(): PDO
    {
        return $this->db;
    }

    public function getRoleId(string $nom): ?int
    {
        $stmt = $this->db->prepare('SELECT id FROM role WHERE nom = ?');
        $stmt->execute([strtoupper($nom)]);
        $row = $stmt->fetch();

        if ($row === false) {
            return null;
        }

        return (int) $row['id'];
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*, r.nom AS role FROM utilisateur u JOIN role r ON r.id = u.id_role WHERE u.email = ? LIMIT 1');
        $stmt->execute([mb_strtolower(trim($email))]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT u.id, u.nom, u.prenom, u.email, u.id_role, r.nom AS role, c.id AS client_id, c.date_inscription FROM utilisateur u JOIN role r ON r.id = u.id_role LEFT JOIN client c ON c.id_utilisateur = u.id WHERE u.id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function all(): array
    {
        return $this->db->query('SELECT u.id, u.nom, u.prenom, u.email, r.nom AS role, c.id AS client_id, c.date_inscription FROM utilisateur u JOIN role r ON r.id = u.id_role LEFT JOIN client c ON c.id_utilisateur = u.id ORDER BY u.nom, u.prenom')->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, id_role) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([
            trim($data['nom']),
            trim($data['prenom']),
            mb_strtolower(trim($data['email'])),
            password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
            (int) $data['id_role'],
        ]);

        $userId = (int) $this->db->lastInsertId();
        $clientStmt = $this->db->prepare('INSERT INTO client (id_utilisateur, nom, prenom, email) VALUES (?, ?, ?, ?)');
        $clientStmt->execute([$userId, trim($data['nom']), trim($data['prenom']), mb_strtolower(trim($data['email']))]);

        return $userId;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare('UPDATE utilisateur SET nom = ?, prenom = ?, email = ?, id_role = ? WHERE id = ?');

        $ok = $stmt->execute([
            trim($data['nom']),
            trim($data['prenom']),
            mb_strtolower(trim($data['email'])),
            (int) $data['id_role'],
            $id,
        ]);
        if ($ok) {
            $clientStmt = $this->db->prepare('UPDATE client SET nom=?, prenom=?, email=? WHERE id_utilisateur=?');
            $clientStmt->execute([trim($data['nom']), trim($data['prenom']), mb_strtolower(trim($data['email'])), $id]);
        }

        return $ok;
    }

    public function ensureClient(int $id): void
    {
        $stmt = $this->db->prepare('INSERT INTO client (id_utilisateur, nom, prenom, email) SELECT id, nom, prenom, email FROM utilisateur WHERE id=? ON CONFLICT(id_utilisateur) DO UPDATE SET nom=excluded.nom, prenom=excluded.prenom, email=excluded.email');
        $stmt->execute([$id]);
    }

    public function updatePassword(int $id, string $password): bool
    {
        $stmt = $this->db->prepare('UPDATE utilisateur SET mot_de_passe = ? WHERE id = ?');

        return $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM utilisateur WHERE id = ?');

        return $stmt->execute([$id]);
    }

    public function roles(): array
    {
        return $this->db->query("SELECT id, nom FROM role WHERE nom IN ('ADMINISTRATEUR', 'GESTIONNAIRE', 'UTILISATEUR') ORDER BY id")->fetchAll();
    }

    public function createPasswordResetToken(int $utilisateurId, string $tokenHash, string $expiresAt): bool
    {
        $invalider = $this->db->prepare(
            "UPDATE passwords_reset
             SET used_at = datetime('now')
             WHERE utilisateur_id = :uid AND used_at IS NULL"
        );
        $invalider->execute([':uid' => $utilisateurId]);

        $inserer = $this->db->prepare(
            'INSERT INTO passwords_reset (utilisateur_id, token_hash, expires_at)
             VALUES (:uid, :token_hash, :expires_at)'
        );

        return $inserer->execute([
            ':uid'        => $utilisateurId,
            ':token_hash' => $tokenHash,
            ':expires_at' => $expiresAt,
        ]);
    }

    public function findValidPasswordResetToken(string $tokenHash): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT id, utilisateur_id, expires_at, used_at
             FROM passwords_reset
             WHERE token_hash = :token_hash
               AND used_at IS NULL
               AND expires_at > datetime('now')
             LIMIT 1"
        );
        $stmt->execute([':token_hash' => $tokenHash]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function markPasswordResetTokenUsed(int $resetId): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE passwords_reset
             SET used_at = datetime('now')
             WHERE id = :id
               AND used_at IS NULL
               AND expires_at > datetime('now')"
        );
        $stmt->execute([':id' => $resetId]);

        return $stmt->rowCount() === 1;
    }

}
