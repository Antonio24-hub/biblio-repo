<?php

use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	/*$router->get('/', function() use ($app) {
		$app->render('welcome');
	});*/

	Flight::route('/test-db', function () {
		$db = Flight::db();
		$stmt = $db->query('SELECT 1');
		echo 'Connexion MySQL OK';
	});
	//route pour le select
	$router->get('/log', [ApiExampleController::class, 'renderHome']);

	//bilan
	$router->post('/se-connecter', [ApiExampleController::class, 'seConnecter']);

	


	/*$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});*/
	
}, [ SecurityHeadersMiddleware::class ]);