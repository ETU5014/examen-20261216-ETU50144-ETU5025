<?php

// Création de la base SQLite : php database/init.php
try {
    // 1. CONNEXION SQLITE

    $pdo = new PDO('sqlite:' . __DIR__ . '/cooperative.sqlite');

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec('PRAGMA foreign_keys = ON');


    // 2. CREATION DES TABLES
    // PARCELLES
    $pdo->exec("CREATE TABLE IF NOT EXISTS parcelles (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL UNIQUE,
        surface_hectares NUMERIC NOT NULL CHECK (surface_hectares > 0),
        description TEXT
    )");

    // TRACTEURS
    $pdo->exec("CREATE TABLE IF NOT EXISTS tracteurs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        immatriculation TEXT NOT NULL UNIQUE,
        marque TEXT NOT NULL,
        modele TEXT,
        recette_minimum NUMERIC NOT NULL
    )");

    // CHAUFFEURS
    $pdo->exec("CREATE TABLE IF NOT EXISTS chauffeurs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nom TEXT NOT NULL,
        prenom TEXT NOT NULL,
        telephone TEXT
    )");

    // AFFECTATIONS : chauffeur et tracteur pour une journée
    $pdo->exec("CREATE TABLE IF NOT EXISTS affectations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        jour TEXT NOT NULL,
        tracteur_id INTEGER NOT NULL,
        chauffeur_id INTEGER NOT NULL,

        FOREIGN KEY (tracteur_id) REFERENCES tracteurs(id),
        FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id),

        UNIQUE (jour, tracteur_id),
        UNIQUE (jour, chauffeur_id)
    )");


    // INTERVENTIONS
    $pdo->exec("CREATE TABLE IF NOT EXISTS interventions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        affectation_id INTEGER NOT NULL,
        date_debut TEXT NOT NULL,
        date_fin TEXT NOT NULL,
        surface_hectares NUMERIC NOT NULL,
        recette NUMERIC NOT NULL,
        cout_gasoil NUMERIC NOT NULL,
        parcelle_id INTEGER,
        FOREIGN KEY (parcelle_id) REFERENCES parcelles(id),

        FOREIGN KEY (affectation_id) REFERENCES affectations(id),

        CHECK (surface_hectares > 0),
        CHECK (recette >= 0),
        CHECK (cout_gasoil >= 0)
    )");


    // PANNES
    $pdo->exec("CREATE TABLE IF NOT EXISTS pannes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        tracteur_id INTEGER NOT NULL,
        date_debut TEXT NOT NULL,
        date_fin TEXT,
        description TEXT,

        FOREIGN KEY (tracteur_id) REFERENCES tracteurs(id)
    )");


    // PARAMETRES DE SALAIRE
    $pdo->exec("CREATE TABLE IF NOT EXISTS parametres_salaire (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        date_effet TEXT NOT NULL,
        taux_bas NUMERIC NOT NULL,
        taux_haut NUMERIC NOT NULL,

        CHECK (taux_bas >= 0),
        CHECK (taux_haut >= 0)
    )");


    // SALAIRES JOURNALIERS
    // Les valeurs sont conservées pour préserver l'historique.

    $pdo->exec("CREATE TABLE IF NOT EXISTS salaires (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        affectation_id INTEGER NOT NULL UNIQUE,
        parametre_id INTEGER NOT NULL,
        recette_journaliere NUMERIC NOT NULL,
        recette_minimum NUMERIC NOT NULL,
        taux_applique NUMERIC NOT NULL,
        montant_salaire NUMERIC NOT NULL,

        FOREIGN KEY (affectation_id) REFERENCES affectations(id),
        FOREIGN KEY (parametre_id) REFERENCES parametres_salaire(id)
    )");

    // 3. INSERTION DES DONNEES DE TEST
    $nombre = $pdo->query(
        'SELECT COUNT(*) FROM tracteurs'
    )->fetchColumn();

    if ($nombre == 0) {

        $pdo->beginTransaction();

        // TRACTEURS
        $pdo->exec("
            INSERT INTO tracteurs
            (immatriculation, marque, modele, recette_minimum)
            VALUES
            ('1234 TAA', 'John Deere', '5050D', 100000),
            ('2345 TAA', 'Massey Ferguson', 'MF 240', 120000),
            ('3456 TAA', 'New Holland', 'TT 55', 110000)
        ");


        // CHAUFFEURS
        $pdo->exec("
            INSERT INTO chauffeurs
            (nom, prenom, telephone)
            VALUES
            ('Rakoto', 'Jean', '0341234567'),
            ('Rabe', 'Michel', '0331234567'),
            ('Andria', 'Paul', '0321234567')
        ");


        // AFFECTATIONS SUR 3 JOURS
        $pdo->exec("
            INSERT INTO affectations
            (jour, tracteur_id, chauffeur_id)
            VALUES
            ('2026-12-14', 1, 1),
            ('2026-12-14', 2, 2),
            ('2026-12-14', 3, 3),

            ('2026-12-15', 1, 2),
            ('2026-12-15', 2, 3),
            ('2026-12-15', 3, 1),

            ('2026-12-16', 1, 3),
            ('2026-12-16', 2, 1),
            ('2026-12-16', 3, 2)
        ");


        // INTERVENTIONS : 10 INTERVENTIONS SUR 3 JOURS
        $pdo->exec("
            INSERT INTO interventions
            (affectation_id, date_debut, date_fin,
             surface_hectares, recette, cout_gasoil)
            VALUES

            (1, '2026-12-14 08:00:00',
                '2026-12-14 10:00:00', 2.5, 150000, 20000),

            (1, '2026-12-14 10:30:00',
                '2026-12-14 12:00:00', 1.5, 80000, 12000),

            (2, '2026-12-14 08:00:00',
                '2026-12-14 11:00:00', 3.0, 130000, 25000),

            (3, '2026-12-14 09:00:00',
                '2026-12-14 12:00:00', 2.0, 90000, 18000),

            (4, '2026-12-15 08:00:00',
                '2026-12-15 10:00:00', 2.5, 160000, 22000),

            (4, '2026-12-15 10:30:00',
                '2026-12-15 12:00:00', 1.0, 70000, 10000),

            (5, '2026-12-15 08:00:00',
                '2026-12-15 11:00:00', 3.5, 140000, 30000),

            (6, '2026-12-15 09:00:00',
                '2026-12-15 12:00:00', 2.0, 95000, 15000),

            (7, '2026-12-16 08:00:00',
                '2026-12-16 10:00:00', 2.5, 180000, 25000),

            (8, '2026-12-16 08:00:00',
                '2026-12-16 11:00:00', 3.0, 125000, 20000)
        ");


        // PANNES
        $pdo->exec("
            INSERT INTO pannes
            (tracteur_id, date_debut, date_fin, description)
            VALUES
            (3, '2026-12-10', '2026-12-11', 'Panne mecanique')
        ");


        // PARAMETRES DE SALAIRE
        $pdo->exec("
            INSERT INTO parametres_salaire
            (date_effet, taux_bas, taux_haut)
            VALUES
            ('2026-01-01', 6, 20)
        ");

        $pdo->commit();
    }


    echo 'Base SQLite créée avec succès !';

} catch (PDOException $e) {

    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo 'Erreur SQLite : ' . $e->getMessage();
}

$pdo->exec("
    INSERT INTO parcelles (nom, surface_hectares, description)
    VALUES
    ('Parcelle A', 2.5, 'Parcelle de test'),
    ('Parcelle B', 1.5, 'Parcelle de test'),
    ('Parcelle C', 3.0, 'Parcelle de test'),
    ('Parcelle D', 2.0, 'Parcelle de test'),
    ('Parcelle E', 2.5, 'Parcelle de test'),
    ('Parcelle F', 1.0, 'Parcelle de test'),
    ('Parcelle G', 3.5, 'Parcelle de test'),
    ('Parcelle H', 2.0, 'Parcelle de test'),
    ('Parcelle I', 2.5, 'Parcelle de test'),
    ('Parcelle J', 3.0, 'Parcelle de test')
");

// /opt/lampp/bin/php -S localhost:8000 -t public