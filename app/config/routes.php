<?php
use Flight;
use app\controllers\ApiExampleController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\LivreDetailController;
use app\controllers\AuthController;
use app\controllers\ClientController;
use app\middlewares\AuthMiddleware;
use app\controllers\ProductController;
use app\controllers\CategoryController;


/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', [app\controllers\LivreController::class, 'liste']);
	$router->get('/auth/register', [AuthController::class, 'registerForm']);
	$router->post('/auth/register', [AuthController::class, 'register']);
	$router->get('/auth/connexion', [AuthController::class, 'loginForm']);
	$router->post('/auth/connexion', [AuthController::class, 'login']);
	$router->get('/auth/deconnexion', [AuthController::class, 'logout']);

	$router->group('/clients', function(Router $router) {
		$router->get('', [ClientController::class, 'index']);
		$router->get('/creation', [ClientController::class, 'createForm']);
		$router->post('/creation', [ClientController::class, 'create']);
		$router->get('/detail/@id:[0-9]+', [ClientController::class, 'detail']);
		$router->get('/modifier/@id:[0-9]+', [ClientController::class, 'editForm']);
		$router->post('/modifier/@id:[0-9]+', [ClientController::class, 'update']);
		$router->post('/supprimer/@id:[0-9]+', [ClientController::class, 'delete']);
	}, [AuthMiddleware::class]);

	// Étape 1 : produits et catégories
	$router->get('/produits', [ProductController::class, 'index']);
	$router->get('/produits/detail/@id:[0-9]+', [ProductController::class, 'detail']);
	$router->get('/categories', [CategoryController::class, 'index']);

	$router->group('/produits', function(Router $router) {
		$router->get('/creation', [ProductController::class, 'createForm']);
		$router->post('/creation', [ProductController::class, 'create']);
		$router->get('/modifier/@id:[0-9]+', [ProductController::class, 'editForm']);
		$router->post('/modifier/@id:[0-9]+', [ProductController::class, 'update']);
		$router->post('/supprimer/@id:[0-9]+', [ProductController::class, 'delete']);
	}, [AuthMiddleware::class]);

	$router->group('/categories', function(Router $router) {
		$router->post('/creation', [CategoryController::class, 'create']);
	}, [AuthMiddleware::class]);

	$router->get('/livres/creation', [app\controllers\LivreController::class, 'creation']);
	$router->post('/livres/ajouter', [app\controllers\LivreController::class, 'ajouter']);
	//route pour le select
	$router->get('/log', [ApiExampleController::class, 'renderHome']);

	//bilan
	$router->post('/se-connecter', [ApiExampleController::class, 'seConnecter']);

	$router->get('/livres', [app\controllers\LivreController::class, 'liste']);

	Flight::route('/test-db', function () {
    $db = Flight::db();

    $livres = $db->fetchAll("SELECT * FROM livre");

    Flight::json($livres);
});

	$router->get('/livre/detail/@id', [
    LivreDetailController::class,
    'detail'
]);
	


	/*$router->group('/api', function() use ($router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/users/@id:[0-9]', [ ApiExampleController::class, 'getUser' ]);
		$router->post('/users/@id:[0-9]', [ ApiExampleController::class, 'updateUser' ]);
	});*/
	
}, [ SecurityHeadersMiddleware::class ]);