<?php

declare(strict_types=1);

namespace app\metier;

use app\models\UtilisateurModel;
use PDO;
use Flight;

class AuthMetier
{
    private UtilisateurModel $utilisateurModel;
    private PDO $db;

    public function __construct(UtilisateurModel $utilisateurModel)
    {
        $this->utilisateurModel = $utilisateurModel;
        $this->db = $utilisateurModel->getDb();
    }

    public function demanderReinitialisation(array $donnees, string $baseResetUrl): array
    {
        $erreurs = [];
        $email = mb_strtolower(trim((string) ($donnees['email'] ?? '')));

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Veuillez saisir une adresse e-mail valide.';
            return [
                'succes'  => false,
                'erreurs' => $erreurs,
                'devLink' => null,
            ];
        }

        $utilisateur = $this->utilisateurModel->findByEmail($email);
        $devLink = null;

        if ($utilisateur !== null) {
            $jetonBrut = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $jetonBrut);
            $expiresAt = gmdate('Y-m-d H:i:s', time() + 1800); // expire dans 30 minutes

            $this->utilisateurModel->createPasswordResetToken(
                (int) $utilisateur['id'],
                $tokenHash,
                $expiresAt
            );

            $separateur = str_contains($baseResetUrl, '?') ? '&' : '?';
            $devLink = $baseResetUrl . $separateur . 'token=' . urlencode($jetonBrut);
        }

        return [
            'succes'  => true,
            'erreurs' => [],
            'devLink' => $devLink,
        ];
    }

    public function verifierJeton(string $jetonBrut): bool
    {
        return $this->trouverJetonValide($jetonBrut) !== null;
    }

    public function reinitialiserMotDePasse(array $donnees): array
    {
        $erreurs = [];
        $jetonBrut = trim((string) ($donnees['token'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $confirmation = (string) ($donnees['mot_de_passe_confirmation'] ?? '');

        $enregistrement = $this->trouverJetonValide($jetonBrut);
        if ($enregistrement === null) {
            $erreurs['token'] = 'Ce lien de réinitialisation est invalide, expiré ou déjà utilisé.';
            return [
                'succes'       => false,
                'token_valide' => false,
                'erreurs'      => $erreurs,
            ];
        }

        if (mb_strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }

        if ($motDePasse !== $confirmation) {
            $erreurs['mot_de_passe_confirmation'] = 'Les deux mots de passe ne correspondent pas.';
        }

        if (!empty($erreurs)) {
            return [
                'succes'       => false,
                'token_valide' => true,
                'erreurs'      => $erreurs,
            ];
        }

        $this->db->beginTransaction();
        try {
            if (!$this->utilisateurModel->markPasswordResetTokenUsed((int) $enregistrement['id'])) {
                $this->db->rollBack();
                return [
                    'succes'       => false,
                    'token_valide' => false,
                    'erreurs'      => ['token' => "Ce lien a expiré ou vient d'être utilisé."],
                ];
            }

            if (!$this->utilisateurModel->updatePassword((int) $enregistrement['utilisateur_id'], $motDePasse)) {
                $this->db->rollBack();
                return [
                    'succes'       => false,
                    'token_valide' => true,
                    'erreurs'      => ['mot_de_passe' => 'Impossible de mettre à jour le mot de passe.'],
                ];
            }

            $this->db->commit();
        } catch (\Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }

        return [
            'succes'       => true,
            'token_valide' => false,
            'erreurs'      => [],
        ];
    }

    private function trouverJetonValide(string $jetonBrut): ?array
    {
        $jetonBrut = trim($jetonBrut);
        if ($jetonBrut === '' || !ctype_xdigit($jetonBrut)) {
            return null;
        }

        return $this->utilisateurModel->findValidPasswordResetToken(hash('sha256', $jetonBrut));
    }
}