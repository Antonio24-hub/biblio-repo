<?php

declare(strict_types=1);

namespace app\controllers;

use app\models\ReservationModel;
use Flight;

class ReservationController
{
    private ReservationModel $model;

    public function __construct() { $this->model = new ReservationModel(Flight::db()); }

    public function index(): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        if ($role !== 'UTILISATEUR') Flight::halt(403,'Réservation réservée aux utilisateurs.');
        Flight::render('reservations/liste',['reservations'=>$this->model->forUser((int)$_SESSION['utilisateur']['id'])]);
    }

    public function create($livreId): void
    {
        $role = $_SESSION['utilisateur']['role'] ?? null;
        if ($role !== 'UTILISATEUR') Flight::halt(403,'Réservation réservée aux utilisateurs.');
        $livre = $this->model->getLivre((int)$livreId);
        if (!$livre) Flight::halt(404,'Livre introuvable');
        $result = $this->model->create((int)$_SESSION['utilisateur']['id'], (int)$livreId);
        Flight::redirect('/reservations' . ($result['succes'] ? '?success=1' : '?error=' . urlencode($result['erreur'])));
    }
}
