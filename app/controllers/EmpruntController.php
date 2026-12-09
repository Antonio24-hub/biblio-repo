<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\EmpruntModel;
use Flight;

class EmpruntController
{
    private EmpruntModel $model;

    public function __construct()
    {
        $this->model = new EmpruntModel(Flight::db());
    }

    public function index(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'UTILISATEUR') {
            Flight::halt(403, 'Cette liste est réservée aux utilisateurs.');
        }
        $userId = (int) ($_SESSION['utilisateur']['id'] ?? 0);
        Flight::render('emprunts/liste', [
            'emprunts' => $this->model->forUser($userId),
        ]);
    }

    public function createForm($livreId): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'UTILISATEUR') {
            Flight::halt(403, 'La demande d’emprunt est réservée aux utilisateurs.');
        }
        $livre = $this->model->getLivre((int) $livreId);
        if (!$livre) {
            Flight::halt(404, 'Livre introuvable');
        }
        Flight::render('emprunts/formulaire', [
            'livre' => $livre,
            'erreur' => null,
            'dateRetour' => date('Y-m-d', strtotime('+14 days')),
        ]);
    }

    public function create(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'UTILISATEUR') {
            Flight::halt(403, 'La demande d’emprunt est réservée aux utilisateurs.');
        }
        $data = Flight::request()->data->getData();
        $livreId = (int) ($data['livre_id'] ?? 0);
        $dateRetour = trim((string) ($data['date_retour_prevue'] ?? ''));

        if ($livreId <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateRetour)) {
            $livre = $this->model->getLivre($livreId);
            Flight::render('emprunts/formulaire', [
                'livre' => $livre,
                'erreur' => 'Choisissez une date de retour valide.',
                'dateRetour' => date('Y-m-d', strtotime('+14 days')),
            ]);
            return;
        }

        if ($dateRetour <= date('Y-m-d')) {
            $livre = $this->model->getLivre($livreId);
            Flight::render('emprunts/formulaire', [
                'livre' => $livre,
                'erreur' => 'La date de retour doit être postérieure à aujourd’hui.',
                'dateRetour' => $dateRetour,
            ]);
            return;
        }

        $result = $this->model->create(
            (int) $_SESSION['utilisateur']['id'],
            $livreId,
            $dateRetour
        );

        if (!$result['succes']) {
            $livre = $this->model->getLivre($livreId);
            Flight::render('emprunts/formulaire', [
                'livre' => $livre,
                'erreur' => $result['erreur'],
                'dateRetour' => $dateRetour,
            ]);
            return;
        }

        Flight::redirect('/emprunts?success=1');
    }

    public function gestion(): void
    {
        $this->requireGestionnaire();
        Flight::render('emprunts/gestion', ['emprunts' => $this->model->allRequests(), 'mode' => 'gestionnaire']);
    }

    public function administration(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'ADMINISTRATEUR') {
            Flight::halt(403, 'Cette page est réservée aux administrateurs.');
        }
        Flight::render('emprunts/gestion', ['emprunts' => $this->model->allRequests(), 'mode' => 'administrateur']);
    }

    public function valider($id): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'ADMINISTRATEUR') {
            Flight::halt(403, 'Acceptation réservée aux administrateurs.');
        }
        $this->model->validateRequest((int)$id);
        Flight::redirect('/administration/statistiques?success=1');
    }

    public function refuser($id): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'ADMINISTRATEUR') {
            Flight::halt(403, 'Refus réservé aux administrateurs.');
        }
        $this->model->refuseRequest((int)$id);
        Flight::redirect('/administration/statistiques?success=1');
    }

    public function retour($id): void
    {
        $this->requireGestionnaire();
        $this->model->returnBook((int)$id);
        Flight::redirect('/emprunts/gestion?success=1');
    }

    private function requireGestionnaire(): void
    {
        if (($_SESSION['utilisateur']['role'] ?? null) !== 'GESTIONNAIRE') {
            Flight::halt(403, 'Cette action est réservée aux gestionnaires.');
        }
    }
}
