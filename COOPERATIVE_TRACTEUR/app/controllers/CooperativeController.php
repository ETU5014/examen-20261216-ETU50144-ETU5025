<?php

namespace app\controllers;

use flight\Engine;

use app\models\CooperativeModel;


class CooperativeController {

    private $app;

    public function __construct(Engine $app) {
        $this->app = $app;
    }

    public function afficherDonnees() {

        // Get database connection
        $db = $this->app->db();

        // Create model
        $model = new CooperativeModel($db);

        // Retrieve data from each table
        $depots = $model->getDepots();
        $motos = $model->getMotos();
        $livreurs = $model->getLivreurs();
        $zones = $model->getZones();

        // Send data to the view
        $this->app->render('cooperative', ['depots' => $depots,'motos' => $motos,'livreurs' => $livreurs,'zones' => $zones]);
    }
}