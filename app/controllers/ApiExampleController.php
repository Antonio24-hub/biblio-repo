<?php

namespace app\controllers;
use app\models\Select;
use flight\Engine;
use Flight;

class ApiExampleController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function renderHome() {
		Flight::render('login');
	}

	public function seConnecter() {
		$email= $_POST['email'];
		$_SESSION['email'] = $email;
		$model = new Select(Flight::db());
		$logSuccess = $model->findByEmail($email);
		Flight::render('message', [
			'logSuccess' => $logSuccess
		]);
	 }

	 public function envoyerMessage() {
		$email= $_SESSION['email'];
		$message= $_POST['message'];
		$model= new Select(Flight::db());
		$envoyerMessage= $model->envoyerMessage($email, $message);

		Flight::render('message', [
			'envoyerMessage' => $envoyerMessage
		]);
	 
}

	}

	
	
	
	
