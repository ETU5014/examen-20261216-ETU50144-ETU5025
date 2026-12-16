<?php

use app\controllers\CooperativeController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;
use app\controllers\ProduitController;

/** 
 * @var Router $router 
 * @var Engine $app
 */

// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', function() use ($app) {
    $controller = new CooperativeController($app);
    $controller->afficherDonnees();
	});
	
	$router->get('/cooperative', function() use ($app) {
	    $controller = new CooperativeController($app);
	    $controller->afficherDonnees();
	});
}, [ SecurityHeadersMiddleware::class ]);