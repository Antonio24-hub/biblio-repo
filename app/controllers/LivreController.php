<?php
namespace app\controllers;

use Flight;
use app\models\LivreModel;


class LivreController
{
    private $db;
    private $livreModel;

    public function __construct()
    {
        $this->db = Flight::db();
        $this->livreModel = new LivreModel($this->db);
    }

    public function liste()
    {
        $livres = $this->livreModel->getAll();

        Flight::render('livres/liste_livre.php', [
            'livres' => $livres
        ]);
    }

}
