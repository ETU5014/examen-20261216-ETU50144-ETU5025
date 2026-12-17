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

    // Page des interventions
    public function afficherInterventions() {
        $tracteurs = $this->model->getTracteurs();
        $chauffeurs = $this->model->getChauffeurs();
        $parcelles = $this->model->getParcelles();

        $this->app->render('interventions', [
            'tracteurs' => $tracteurs,
            'chauffeurs' => $chauffeurs,
            'parcelles' => $parcelles
        ]);
    }

        // Afficher la liste des interventions enregistrées
    public function afficherListeInterventions() {
        $interventions = $this->model->getListeInterventions();

        $this->app->render('liste-interventions', [
            'interventions' => $interventions
        ]);
    }

    // Enregistrer une intervention
    public function enregistrerIntervention() {
        $donnees = $this->app->request()->data->getData();
    
        try {
            $this->model->ajouterIntervention($donnees);
    
            $this->app->redirect('/liste-interventions?success=1');
        } catch (\Exception $e) {
            $this->app->redirect('/interventions?error=1');
        }
    }

    // Consulter les activités d'une journée
    public function afficherJournalier() {
        $donnees = $this->app->request()->query->getData();

        $activites = [];
        $rentables = [];
        $jour = '';

        if (isset($donnees['jour']) && $donnees['jour'] != '') {
            $jour = $donnees['jour'];
            $activites = $this->model->getActivitesJour($jour);
            $rentables = $this->model->getInterventionsRentables($jour);
        }

        $this->app->render('journalier', [
            'jour' => $jour,
            'activites' => $activites,
            'rentables' => $rentables
        ]);
    }

    // Consulter les salaires
    public function afficherSalaires() {
        $donnees = $this->app->request()->query->getData();

        $salaires = [];
        $jour = '';

        if (isset($donnees['jour']) && $donnees['jour'] != '') {
            $jour = $donnees['jour'];
            $salaires = $this->model->getSalairesJour($jour);
        }

        $this->app->render('salaires', [
            'jour' => $jour,
            'salaires' => $salaires
        ]);
    }

    // Afficher les paramètres
    public function afficherParametres() {
        $this->app->render('parametres');
    }

    // Enregistrer les nouveaux pourcentages
    public function enregistrerParametres() {
        $donnees = $this->app->request()->data->getData();

        try {
            $this->model->ajouterParametres($donnees);
            $this->app->redirect('/parametres?success=1');
        } catch (\Exception $e) {
            $this->app->redirect('/parametres?error=1');
        }
    }

    // Afficher la disponibilité des tracteurs
    public function afficherDisponibilite() {
        $donnees = $this->app->request()->query->getData();

        $date = $donnees['date'] ?? '';
        $tracteurs = [];

        if ($date != '') {
            $tracteurs = $this->model->getDisponibiliteTracteurs($date);
        }

        $this->app->render('disponibilite', [
            'date' => $date,
            'tracteurs' => $tracteurs
        ]);
    }

    // Afficher les bénéfices
    public function afficherBenefices() {
        $tracteurs = $this->model->getBeneficesTracteurs();
        $jours = $this->model->getBeneficesJours();

        $this->app->render('benefices', [
            'tracteurs' => $tracteurs,
            'jours' => $jours
        ]);
    }

    // Afficher le bilan mensuel
    public function afficherBilanMensuel() {
        $donnees = $this->app->request()->query->getData();
    
        $mois = $donnees['mois'] ?? date('Y-m');
        $bilan = $this->model->getBilanMensuel($mois);
    
        $this->app->render('bilan-mensuel', [
            'mois' => $mois,
            'bilan' => $bilan
        ]);
    }

}