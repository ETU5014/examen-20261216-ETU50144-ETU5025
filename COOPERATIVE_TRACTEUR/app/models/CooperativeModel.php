<?php

namespace app\models;

use PDO;

class CooperativeModel {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getDepots() {
        $sql = "SELECT * FROM DEPOT";
        $resultat = $this->db->query($sql);

        return $resultat->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMotos() {
        $sql = "SELECT * FROM MOTO";
        $resultat = $this->db->query($sql);

        return $resultat->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLivreurs() {
        $sql = "SELECT * FROM LIVREUR";
        $resultat = $this->db->query($sql);

        return $resultat->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getZones() {
        $sql = "SELECT * FROM ZONE";
        $resultat = $this->db->query($sql);

        return $resultat->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>