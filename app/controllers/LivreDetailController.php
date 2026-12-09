<?php

namespace app\controllers;

use Flight;
use app\models\LivreDetailModel;

class LivreDetailController
{
    private $model;

    public function __construct()
    {
        $this->model = new LivreDetailModel(Flight::db());
    }

    public function detail($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if ($id === false || $id <= 0) {
            Flight::halt(404, 'Identifiant invalide.');
            return;
        }

        $livre = $this->model->getDetail($id);

        if (!$livre) {
            Flight::halt(404, 'Livre introuvable.');
            return;
        }

        $emprunts = $this->model->getEmprunts($id);

        Flight::render('livres/detail_livre.php', [
            'livre' => $livre,
            'emprunts' => $emprunts
        ]);
    }
}
