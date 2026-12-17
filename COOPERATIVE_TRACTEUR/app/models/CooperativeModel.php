<?php

namespace app\models;

use PDO;

class CooperativeModel {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Récupérer les tracteurs
    public function getTracteurs() {
        $sql = "SELECT * FROM tracteurs ORDER BY id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    // Récupérer toutes les parcelles
    public function getParcelles() {
        $sql = "SELECT * FROM parcelles ORDER BY nom";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Récupérer les chauffeurs
    public function getChauffeurs() {
        $sql = "SELECT * FROM chauffeurs ORDER BY id";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ajouter une intervention

    public function ajouterIntervention($donnees) {
        $this->db->beginTransaction();

        try {
            // Vérifier la parcelle sélectionnée
            $sql = "SELECT id, surface_hectares FROM parcelles WHERE id = ?";
            $req = $this->db->prepare($sql);
            $req->execute([$donnees['parcelle_id']]);
            $parcelle = $req->fetch(PDO::FETCH_ASSOC);

            if (!$parcelle) {
                throw new \Exception("Parcelle introuvable");
            }

            // Rechercher l'affectation du jour
            $sql = "SELECT id FROM affectations WHERE jour = ? AND tracteur_id = ? AND chauffeur_id = ?";
            $req = $this->db->prepare($sql);
            $req->execute([
                $donnees['jour'],
                $donnees['tracteur_id'],
                $donnees['chauffeur_id']
            ]);

            $affectation = $req->fetch(PDO::FETCH_ASSOC);

            if ($affectation) {
                $id = $affectation['id'];
            } else {
                $sql = "INSERT INTO affectations
                        (jour, tracteur_id, chauffeur_id)
                        VALUES (?, ?, ?)";
                $req = $this->db->prepare($sql);
                $req->execute([
                    $donnees['jour'],
                    $donnees['tracteur_id'],
                    $donnees['chauffeur_id']
                ]);
                $id = $this->db->lastInsertId();
            }

            // Enregistrer l'intervention avec la surface de la parcelle
            $sql = "INSERT INTO interventions (affectation_id, parcelle_id, date_debut, date_fin, surface_hectares, recette, cout_gasoil) VALUES (?, ?, ?, ?, ?, ?, ?)";

            $req = $this->db->prepare($sql);
            $req->execute([
                $id,
                $parcelle['id'],
                str_replace('T', ' ', $donnees['date_debut']),
                str_replace('T', ' ', $donnees['date_fin']),
                $parcelle['surface_hectares'],
                $donnees['recette'],
                $donnees['cout_gasoil']
            ]);

            $this->db->commit();

        } catch (\Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    

    // Consulter les activités d'une journée
    public function getActivitesJour($jour) {

        $sql = "SELECT a.id AS affectation_id,a.jour,t.immatriculation,c.nom || ' ' || c.prenom AS chauffeur,SUM(i.surface_hectares) AS surface,SUM(i.recette) AS recette,SUM(i.cout_gasoil) AS gasoil,SUM(i.recette - i.cout_gasoil) AS benefice,t.recette_minimum FROM affectations a JOIN tracteurs t ON a.tracteur_id = t.id JOIN chauffeurs c ON a.chauffeur_id = c.id JOIN interventions i ON i.affectation_id = a.id WHERE a.jour = ? GROUP BY a.id";

        $req = $this->db->prepare($sql);
        $req->execute([$jour]);

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Enregistrer les nouveaux pourcentages
    public function ajouterParametres($donnees) {

        if ($donnees['taux_bas'] < 0 || $donnees['taux_bas'] > 100 ||
            $donnees['taux_haut'] < 0 || $donnees['taux_haut'] > 100 ||
            $donnees['taux_bas'] > $donnees['taux_haut']) {
            throw new \Exception("Pourcentages invalides");
        }

        $sql = "INSERT INTO parametres_salaire (date_effet, taux_bas, taux_haut) VALUES (?, ?, ?)";

        $req = $this->db->prepare($sql);
        $req->execute([
            $donnees['date_effet'],
            $donnees['taux_bas'],
            $donnees['taux_haut']
        ]);
    }

    // Récupérer les paramètres de salaire
    public function getParametres() {

        $sql = "SELECT * FROM parametres_salaire ORDER BY date_effet DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Calculer et enregistrer les salaires d'une journée
    public function getSalairesJour($jour) {

        $activites = $this->getActivitesJour($jour);
        $salaires = [];

        foreach ($activites as $activite) {

            // Vérifier si le salaire est déjà enregistré
            $sql = "SELECT * FROM salaires WHERE affectation_id = ?";

            $req = $this->db->prepare($sql);
            $req->execute([$activite['affectation_id']]);

            $salaire = $req->fetch(PDO::FETCH_ASSOC);

            if (!$salaire) {

                // Chercher le pourcentage applicable à cette date
                $sql = "SELECT * FROM parametres_salaire WHERE date_effet <= ? ORDER BY date_effet DESC, id DESC LIMIT 1";

                $req = $this->db->prepare($sql);
                $req->execute([$jour]);

                $parametre = $req->fetch(PDO::FETCH_ASSOC);

                if (!$parametre) {
                    throw new \Exception("Aucun paramètre de salaire pour cette date");
                }

                // Choisir le taux selon la recette minimum
                if ($activite['recette'] >= $activite['recette_minimum']) {
                    $taux = $parametre['taux_haut'];
                } else {
                    $taux = $parametre['taux_bas'];
                }

                // Calculer le salaire sur la recette journalière
                $montant = $activite['recette'] * $taux / 100;

                // Enregistrer le salaire et le taux appliqué
                $sql = "INSERT INTO salaires (affectation_id, parametre_id, recette_journaliere,  recette_minimum, taux_applique, montant_salaire) VALUES (?, ?, ?, ?, ?, ?)";

                $req = $this->db->prepare($sql);
                $req->execute([
                    $activite['affectation_id'],
                    $parametre['id'],
                    $activite['recette'],
                    $activite['recette_minimum'],
                    $taux,
                    $montant
                ]);

                $salaire = [
                    'taux_applique' => $taux,
                    'montant_salaire' => $montant
                ];
            }

            // Ajouter les informations du salaire au résultat
            $activite['taux_applique'] = $salaire['taux_applique'];
            $activite['montant_salaire'] = $salaire['montant_salaire'];

            $salaires[] = $activite;
        }

        return $salaires;
    }

    // Trouver les interventions les plus rentables d'une journée
    public function getInterventionsRentables($jour) {
        $sql = "SELECT i.*, t.immatriculation, (i.recette - i.cout_gasoil) AS benefice FROM interventions i JOIN affectations a ON i.affectation_id = a.id JOIN tracteurs t ON a.tracteur_id = t.id  WHERE a.jour = ? AND (i.recette - i.cout_gasoil) = ( SELECT MAX(i2.recette - i2.cout_gasoil) FROM interventions i2 JOIN affectations a2 ON i2.affectation_id = a2.id  WHERE a2.jour = a.jour) ORDER BY benefice DESC";

        $req = $this->db->prepare($sql);
        $req->execute([$jour]);

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Calculer le taux de panne mensuel par tracteur
    public function getBilanMensuel($mois) {
        $sql = "WITH RECURSIVE jours(jour) AS (SELECT date(? || '-01') UNION ALL SELECT date(jour, '+1 day') FROM jours  WHERE jour < date(? || '-01', '+1 month', '-1 day')) SELECT t.id, t.immatriculation, COUNT(j.jour) AS jours_panne,  ROUND(COUNT(j.jour) * 100.0 / 22, 2) AS taux_panne FROM tracteurs t  LEFT JOIN jours j  ON strftime('%w', j.jour) NOT IN ('0', '6') AND EXISTS (SELECT 1 FROM pannes p WHERE p.tracteur_id = t.id  AND date(p.date_debut) <= j.jour AND (p.date_fin IS NULL OR date(p.date_fin) >= j.jour)) GROUP BY t.id ORDER BY taux_panne DESC";

        $req = $this->db->prepare($sql);
        $req->execute([$mois, $mois]);

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Vérifier la disponibilité des tracteurs
    public function getDisponibiliteTracteurs($date) {
        $sql = "SELECT t.*, CASE  WHEN EXISTS (SELECT 1 FROM pannes p  WHERE p.tracteur_id = t.id AND date(p.date_debut) <= ? AND ( p.date_fin IS NULL OR date(p.date_fin) >= ? )) THEN 0 ELSE 1  END AS disponible FROM tracteurs t ORDER BY t.id";

        $req = $this->db->prepare($sql);
        $req->execute([$date, $date]);

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    // Calculer le bénéfice total par tracteur
    public function getBeneficesTracteurs() {
        $sql = "SELECT
                    t.id,
                    t.immatriculation,
                    SUM(i.recette) AS recette_totale,
                    SUM(i.cout_gasoil) AS gasoil_total,
                    SUM(i.recette - i.cout_gasoil) AS benefice_total
                FROM tracteurs t
                LEFT JOIN affectations a ON a.tracteur_id = t.id
                LEFT JOIN interventions i ON i.affectation_id = a.id
                GROUP BY t.id
                ORDER BY benefice_total DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Calculer le bénéfice total par jour
    public function getBeneficesJours() {
        $sql = "SELECT
                    a.jour,
                    SUM(i.recette) AS recette_totale,
                    SUM(i.cout_gasoil) AS gasoil_total,
                    SUM(i.recette - i.cout_gasoil) AS benefice_total
                FROM affectations a
                JOIN interventions i ON i.affectation_id = a.id
                GROUP BY a.jour
                ORDER BY a.jour DESC";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Récupérer toutes les interventions enregistrées
    public function getListeInterventions() {
        $sql = "SELECT i.id,a.jour,t.immatriculation,c.nom || ' ' || c.prenom AS chauffeur,i.date_debut,i.date_fin,i.surface_hectares,i.recette,i.cout_gasoil,(i.recette - i.cout_gasoil) AS benefice FROM interventions i JOIN affectations a ON i.affectation_id = a.id JOIN tracteurs t ON a.tracteur_id = t.id JOIN chauffeurs c ON a.chauffeur_id = c.id ORDER BY a.jour DESC, i.date_debut DESC";

        $req = $this->db->prepare($sql);
        $req->execute();

        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}