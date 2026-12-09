<?php

declare(strict_types=1);

namespace app\controllers;

use Flight;

class AdministrationController
{
    public function statistiques(): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        if (!in_array($role, ['GESTIONNAIRE','ADMINISTRATEUR'], true)) Flight::halt(403,'Statistiques réservées au gestionnaire et à l’administrateur.');
        $db=Flight::db();
        $data=[
            'livres'=>(int)$db->query('SELECT COUNT(*) FROM livre')->fetchColumn(),
            'utilisateurs'=>(int)$db->query('SELECT COUNT(*) FROM utilisateur')->fetchColumn(),
            'emprunts_attente'=>(int)$db->query("SELECT COUNT(*) FROM emprunt WHERE statut='EN_ATTENTE'")->fetchColumn(),
            'emprunts_cours'=>(int)$db->query("SELECT COUNT(*) FROM emprunt WHERE statut='EMPRUNTÉ'")->fetchColumn(),
            'reservations'=>(int)$db->query("SELECT COUNT(*) FROM reservation r JOIN statut s ON s.id=r.id_statut WHERE s.libelle='EN_ATTENTE'")->fetchColumn(),
        ];
        Flight::render('administration/statistiques',['stats'=>$data]);
    }

    public function regles(): void
    {
        $this->requireAdmin();
        $db=Flight::db();
        $regles=$db->query('SELECT cle,valeur FROM regle ORDER BY cle')->fetchAll();
        Flight::render('administration/regles',['regles'=>$regles]);
    }

    public function updateRegles(): void
    {
        $this->requireAdmin();
        $data=Flight::request()->data->getData();
        $db=Flight::db();
        $allowed=['duree_emprunt_jours','limite_emprunts_utilisateur','reservation_active_jours'];
        foreach($allowed as $cle) {
            $valeur=trim((string)($data[$cle]??''));
            if(filter_var($valeur,FILTER_VALIDATE_INT)===false || (int)$valeur<1) Flight::halt(422,'Chaque règle doit être un entier positif.');
            $stmt=$db->prepare('INSERT INTO regle(cle,valeur) VALUES(?,?) ON CONFLICT(cle) DO UPDATE SET valeur=excluded.valeur');
            $stmt->execute([$cle,$valeur]);
        }
        Flight::redirect('/administration/regles?success=1');
    }

    private function requireAdmin(): void { if(($_SESSION['utilisateur']['role']??null)!=='ADMINISTRATEUR') Flight::halt(403,'Configuration réservée aux administrateurs.'); }
}
