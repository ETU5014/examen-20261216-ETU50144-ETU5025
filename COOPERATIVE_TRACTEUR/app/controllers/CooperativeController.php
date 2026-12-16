<?php

namespace app\controllers;

use flight\Engine;
use app\models\CooperativeModel;

class CooperativeController {

    private $app;
    private $model;

    public function __construct(Engine $app) {
        $this->app = $app;
        $this->model = new CooperativeModel($app->db());
    }

    // Afficher le formulaire
    public function afficherInterventions() {

        $tracteurs = $this->model->getTracteurs();
        $chauffeurs = $this->model->getChauffeurs();

        $this->app->render('interventions', [
            'tracteurs' => $tracteurs,
            'chauffeurs' => $chauffeurs
        ]);
    }

    // Enregistrer une intervention
    public function enregistrerIntervention() {

        $donnees = $this->app->request()->data->getData();

        try {
            $this->model->ajouterIntervention($donnees);

            $this->app->redirect('/interventions?success=1');

        } catch (\Exception $e) {

            $this->app->redirect('/interventions?error=1');
        }
    }
}