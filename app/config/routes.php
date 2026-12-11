<?php
//use Flight;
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
use app\controllers\EmpruntController;
use app\controllers\ReservationController;
use app\controllers\AdministrationController;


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

	// Mot de passe oublié et réinitialisation
	$router->get('/auth/mot-de-passe-oublie', [AuthController::class, 'forgotPasswordForm']);
	$router->post('/auth/mot-de-passe-oublie', [AuthController::class, 'forgotPassword']);
	$router->get('/auth/reinitialiser-mot-de-passe', [AuthController::class, 'resetPasswordForm']);
	$router->post('/auth/reinitialiser-mot-de-passe', [AuthController::class, 'resetPassword']);
	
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

	// Emprunts réservés aux comptes connectés
	$router->group('/emprunts', function(Router $router) {
		$router->get('', [EmpruntController::class, 'index']);
		$router->get('/creation/@livreId:[0-9]+', [EmpruntController::class, 'createForm']);
		$router->post('/creation', [EmpruntController::class, 'create']);
	}, [AuthMiddleware::class]);

	$router->get('/emprunts/gestion', [EmpruntController::class, 'gestion']);
	$router->post('/emprunts/accepter/@id:[0-9]+', [EmpruntController::class, 'valider']);
	$router->post('/emprunts/refuser/@id:[0-9]+', [EmpruntController::class, 'refuser']);
	$router->post('/emprunts/retour/@id:[0-9]+', [EmpruntController::class, 'retour']);
	$router->get('/administration/emprunts', [EmpruntController::class, 'administration']);

	$router->get('/reservations', [ReservationController::class, 'index']);
	$router->post('/reservations/creation/@livreId:[0-9]+', [ReservationController::class, 'create']);

	$router->get('/administration/statistiques', [AdministrationController::class, 'statistiques']);
	$router->get('/administration/regles', [AdministrationController::class, 'regles']);
	$router->post('/administration/regles', [AdministrationController::class, 'updateRegles']);

	$router->get('/livres/creation', [app\controllers\LivreController::class, 'creation']);
	$router->post('/livres/ajouter', [app\controllers\LivreController::class, 'ajouter']);
	$router->get('/livres/modifier/@id:[0-9]+', [app\controllers\LivreController::class, 'modifierForm']);
	$router->post('/livres/modifier/@id:[0-9]+', [app\controllers\LivreController::class, 'modifier']);
	//route pour le select
	$router->get('/log', [ApiExampleController::class, 'renderHome']);

	//bilan
	$router->post('/se-connecter', [ApiExampleController::class, 'seConnecter']);

	$router->get('/livres', [app\controllers\LivreController::class, 'liste']);

	// point d'entrée sur l'application
	Flight::route('GET /', function () {
    Flight::render('index.php');
	});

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