<?php

namespace app\models;

use PDO;

class CooperativeModel {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Liste des tracteurs
    public function getTracteurs() {
        $sql = "SELECT * FROM tracteurs ORDER BY id";
        $resultat = $this->db->query($sql);

        return $resultat->fetchAll(PDO::FETCH_ASSOC);
    }

    // Liste des chauffeurs
    public function getChauffeurs() {
        $sql = "SELECT * FROM chauffeurs ORDER BY id";
        $resultat = $this->db->query($sql);

        return $resultat->fetchAll(PDO::FETCH_ASSOC);
    }

    // Enregistrer une intervention
    public function ajouterIntervention($donnees) {

        $this->db->beginTransaction();

        try {

            // Chercher une affectation existante
            $sql = "SELECT id FROM affectations
                    WHERE jour = ?
                    AND tracteur_id = ?
                    AND chauffeur_id = ?";

            $req = $this->db->prepare($sql);

            $req->execute([
                $donnees['jour'],
                $donnees['tracteur_id'],
                $donnees['chauffeur_id']
            ]);

            $affectation = $req->fetch(PDO::FETCH_ASSOC);

            if ($affectation) {
                $affectation_id = $affectation['id'];
            } else {

                // Créer une nouvelle affectation
                $sql = "INSERT INTO affectations
                        (jour, tracteur_id, chauffeur_id)
                        VALUES (?, ?, ?)";

                $req = $this->db->prepare($sql);

                $req->execute([
                    $donnees['jour'],
                    $donnees['tracteur_id'],
                    $donnees['chauffeur_id']
                ]);

                $affectation_id = $this->db->lastInsertId();
            }

            // Enregistrer l'intervention
            $sql = "INSERT INTO interventions
                    (affectation_id, date_debut, date_fin,
                     surface_hectares, recette, cout_gasoil)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $req = $this->db->prepare($sql);

            $req->execute([
                $affectation_id,
                $donnees['date_debut'],
                $donnees['date_fin'],
                $donnees['surface_hectares'],
                $donnees['recette'],
                $donnees['cout_gasoil']
            ]);

            $this->db->commit();

            return true;

        } catch (\Exception $e) {

            $this->db->rollBack();

            throw $e;
        }
    }
}