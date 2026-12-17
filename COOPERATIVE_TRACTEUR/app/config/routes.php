<?php

use app\controllers\CooperativeController;
use app\middlewares\SecurityHeadersMiddleware;
use flight\Engine;
use flight\net\Router;

/** @var Router $router */
/** @var Engine $app */

$router->group('', function (Router $router) use ($app) {

    // Interventions
    $router->get('/', function () use ($app) {
        (new CooperativeController($app))->afficherInterventions();
    });

    $router->get('/interventions', function () use ($app) {
        (new CooperativeController($app))->afficherInterventions();
    });

    $router->post('/enregistrer-intervention', function () use ($app) {
        (new CooperativeController($app))->enregistrerIntervention();
    });

    // Activités journalières
    $router->get('/journalier', function () use ($app) {
        (new CooperativeController($app))->afficherJournalier();
    });

    // Salaires
    $router->get('/salaires', function () use ($app) {
        (new CooperativeController($app))->afficherSalaires();
    });

    // Paramètres de salaire
    $router->get('/parametres', function () use ($app) {
        (new CooperativeController($app))->afficherParametres();
    });

    $router->post('/parametres', function () use ($app) {
        (new CooperativeController($app))->enregistrerParametres();
    });

        // Historique des interventions
    $router->get('/liste-interventions', function () use ($app) {
        (new CooperativeController($app))->afficherListeInterventions();
    });

    // Disponibilité des tracteurs
    $router->get('/disponibilite', function () use ($app) {
        (new CooperativeController($app))->afficherDisponibilite();
    });

    // Bénéfices
    $router->get('/benefices', function () use ($app) {
        (new CooperativeController($app))->afficherBenefices();
    });

    // Bilan mensuel
    $router->get('/bilan-mensuel', function () use ($app) {
        (new CooperativeController($app))->afficherBilanMensuel();
    });

}, [SecurityHeadersMiddleware::class]);