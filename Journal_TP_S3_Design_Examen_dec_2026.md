# Journal de travail – TP Préparation Examen (sujet B : coopérative de tracteurs)

> Fichier à remplir **en parallèle** du travail et à rendre avec le projet.
> Renseigner chaque section au fur et à mesure, sans attendre la fin. Les heures sont notées au moment réel de l'action.

---

## 1. Identification du groupe

| Champ | Valeur |
|---|---|
| Promotion | DSP6 |
| Groupe (numéro ou nom) |ETU5014-ETU5025 |
| Lien du dépôt Git | https://github.com/ETU5014/examen-20261216-ETU50144-ETU5025 |
| SGBD choisi (MySQL ou PostgreSQL) | SQLITE|
| Heure de début du TP | 09:00|
| Heure de fin du TP | |

### Membres du binôme

| Nom et prénom | Numéro d'étudiant | Adresse e-mail | Compte Git |
|---|---|---|---|
| Étudiant 1 | ANDRIANARINIAVO Tojotiana Idéalinirina| idealrdideal@gmail.com| ETU5014|
| Étudiant 2 | DESY-Tam Martelin| desytammartelin@gmail.com| desytammartelin-cell|

---

## 2. Répartition du travail

Indiquer pour chaque étape le responsable principal, l'heure de début et l'heure de fin.

| Étape | Responsable (E1, E2 ou les deux) | Début | Fin | Terminée (oui, non, partielle) |
|---|---|---|---|---|
| 1. Conception et base de données | les deux| 09:00| 10:20| Oui|
| 2. Requêtes SQL : activité et bénéfices | les deux| 11:00| 11:10| Oui|
| 3. Pannes et disponibilité | les deux| 11:10| 11:20| Oui|
| 4. Salaire et pourcentages modifiables | les deux| 11:20| 11:30| Oui|
| 5. Application web (3 pages) | | | | |
| Bonus : interventions les plus rentables | | | | |
| Bonus : taux de pannes mensuel | | | | |

### Commits principaux

| Heure | Auteur | Message du commit | Étape concernée |
|---|---|---|---|
| 11:11| ETU5014| Conception et base de données| Partie Requette|
| 12:07| ETU5014| Application web (PHP Flight MVC)| Partie code|
| | | | |

---

## 3. Étape 1 – Conception et base de données

### 3.1 Tables identifiées

| Table | Rôle | Colonnes principales |
|---|---|---|
| tracteurs| Stocker les informations des tracteurs| id, immatriculation, marque, modele, recette_minimum|
| chauffeurs| Stocker les informations des chauffeurs| id, nom, prenom, telephone|
| affectations| 	Associer un tracteur et un chauffeur à une journée| id, jour, tracteur_id, chauffeur_id|
|interventions|	Enregistrer les travaux réalisés|id, affectation_id, date_debut, date_fin, surface_hectares, recette, cout_gasoil|
|pannes|	Enregistrer les pannes des tracteurs|id, tracteur_id, date_debut, date_fin, description|
|parametres_salaire|onserver les taux de salaire applicables|id, date_effet, taux_bas, taux_haut|
|salaires|Conserver le calcul historique des salaires|id, affectation_id, parametre_id, recette_journaliere, recette_minimum, taux_applique, montant_salaire|

### 3.2 Schéma (MCD ou MLD)

Coller ici le schéma (image ou texte) :

```text
TRACTEURS (
    id [PK],
    immatriculation,
    marque,
    modele,
    recette_minimum
)

CHAUFFEURS (
    id [PK],
    nom,
    prenom,
    telephone
)

AFFECTATIONS (
    id [PK],
    jour,
    tracteur_id [FK],
    chauffeur_id [FK]
)

INTERVENTIONS (
    id [PK],
    affectation_id [FK],
    date_debut,
    date_fin,
    surface_hectares,
    recette,
    cout_gasoil
)

PANNES (
    id [PK],
    tracteur_id [FK],
    date_debut,
    date_fin,
    description
)

PARAMETRES_SALAIRE (
    id [PK],
    date_effet,
    taux_bas,
    taux_haut
)

SALAIRES (
    id [PK],
    affectation_id [FK],
    parametre_id [FK],
    recette_journaliere,
    recette_minimum,
    taux_applique,
    montant_salaire
)
```


### 3.3 Choix de conception à justifier

- Où est enregistré le couple chauffeur et tracteur pour une journée ?
  Réponse :Dans la table affectations, qui contient chauffeur_id, tracteur_id et jour. Elle permet d'associer un chauffeur à un tracteur pour une journée.
- Comment est modélisée la panne (période avec date de début et date de fin) ?
  Réponse :  Dans la table pannes, avec les colonnes date_debut et date_fin, qui permettent de connaître la période d'indisponibilité du tracteur. 
- Où est stocké le montant de recette minimum par tracteur ?
  Réponse : Dans la table tracteurs, dans la colonne recette_minimum. Ce montant sert à déterminer le pourcentage de salaire applicable.
- Où sont stockés les pourcentages de salaire (6 % et 20 %) ?
  Réponse : Dans la table parametres_salaire, dans les colonnes taux_bas et taux_haut. La colonne date_effet permet de conserver les changements de pourcentage dans le temps.

### 3.4 Script de création et données de test

Fichiers du dépôt : `database/init.php` (indiquer les noms)

```sql
-- Coller ici les instructions principales (CREATE TABLE)
CREATE TABLE tracteurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    immatriculation TEXT UNIQUE,
    marque TEXT,
    modele TEXT,
    recette_minimum REAL
);

CREATE TABLE chauffeurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT,
    prenom TEXT,
    telephone TEXT
);

CREATE TABLE affectations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    jour TEXT,
    tracteur_id INTEGER,
    chauffeur_id INTEGER,
    FOREIGN KEY (tracteur_id) REFERENCES tracteurs(id),
    FOREIGN KEY (chauffeur_id) REFERENCES chauffeurs(id),
    UNIQUE(jour, tracteur_id),
    UNIQUE(jour, chauffeur_id)
);

CREATE TABLE interventions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    affectation_id INTEGER,
    date_debut TEXT,
    date_fin TEXT,
    surface_hectares REAL,
    recette REAL,
    cout_gasoil REAL,
    FOREIGN KEY (affectation_id) REFERENCES affectations(id)
);
```

Jeu de données : nombre de tracteurs, de chauffeurs, d'interventions, de jours couverts.
Nombre de tracteurs : 3

Nombre de chauffeurs : 3

Nombre d'interventions : 10

Nombre de jours couverts : 3 (du 14 au 16 décembre 2026)

Nombre de pannes enregistrées : 1

---

## 4. Étape 2 – Requêtes SQL : activité et bénéfices

### Demande 1 – Liste par jour des tracteurs et du chauffeur (hectares, recette, gasoil)

```sql
SELECT
    a.jour,
    t.immatriculation,
    c.nom || ' ' || c.prenom AS chauffeur,
    SUM(i.surface_hectares) AS total_hectares,
    SUM(i.recette) AS total_recette,
    SUM(i.cout_gasoil) AS total_gasoil,
    SUM(i.recette - i.cout_gasoil) AS benefice
FROM interventions i
JOIN affectations a ON i.affectation_id = a.id
JOIN tracteurs t ON a.tracteur_id = t.id
JOIN chauffeurs c ON a.chauffeur_id = c.id
GROUP BY a.jour, t.id, c.id
ORDER BY a.jour;

```

Résultat obtenu (copie du tableau ou capture) :

```text
2026-12-14|1234 TAA|Rakoto Jean|4.0|230000|32000|198000
2026-12-14|2345 TAA|Rabe Michel|3|130000|25000|105000
2026-12-14|3456 TAA|Andria Paul|2|90000|18000|72000
2026-12-15|1234 TAA|Rabe Michel|3.5|230000|32000|198000
2026-12-15|2345 TAA|Andria Paul|3.5|140000|30000|110000
2026-12-15|3456 TAA|Rakoto Jean|2|95000|15000|80000
2026-12-16|1234 TAA|Andria Paul|2.5|180000|25000|155000
2026-12-16|2345 TAA|Rakoto Jean|3|125000|20000|105000

```

Difficultés rencontrées : Compréhension de la fonction SUM() ,Utilisation des JOIN, GROUP BY

### Demande 2 – Total du bénéfice par tracteur

```sql
SELECT
    t.immatriculation,
    SUM(i.recette) AS total_recette,
    SUM(i.cout_gasoil) AS total_gasoil,
    SUM(i.recette - i.cout_gasoil) AS total_benefice
FROM interventions i
JOIN affectations a ON i.affectation_id = a.id
JOIN tracteurs t ON a.tracteur_id = t.id
GROUP BY t.id, t.immatriculation
ORDER BY total_benefice DESC;
```

Résultat obtenu :

```text
1234 TAA|640000|89000|551000
2345 TAA|395000|75000|320000
3456 TAA|185000|33000|152000

```

Vérification manuelle d'au moins un total (calcul à la main) :
- Recettes : 230 000 + 230 000 + 180 000 = 640 000 Ar
- Gasoil : 32 000 + 32 000 + 25 000 = 89 000 Ar
- Bénéfice : 640 000 − 89 000 = 551 000 Ar

### Demande 3 – Total du bénéfice par jour

```sql
SELECT
    a.jour,
    SUM(i.recette) AS total_recette,
    SUM(i.cout_gasoil) AS total_gasoil,
    SUM(i.recette - i.cout_gasoil) AS total_benefice
FROM interventions i
JOIN affectations a ON i.affectation_id = a.id
GROUP BY a.jour
ORDER BY a.jour;

```

Résultat obtenu :

```text
2026-12-14|450000|75000|375000
2026-12-15|465000|77000|388000
2026-12-16|305000|45000|260000

```

---

## 5. Étape 3 – Pannes et disponibilité

### Demande 4 – Tracteurs disponibles à une date donnée

Dates testées (au moins une date avec panne, une date sans panne, une date en limite de période) :

| Date testée | Tracteurs attendus | Tracteurs obtenus | Conforme |
|---|---|---|---|
| 10/12/2026 (pendant la panne)| 1234 TAA, 2345 TAA| 1234 TAA, 2345 TAA| Oui|
| 12/12/2026 (sans panne)| 234 TAA, 2345 TAA, 3456 TAA| À exécuter| vérifier|
| 11/12/2026 (limite de fin de panne)| 1234 TAA, 2345 TAA| À exécuter| A vérifier|

```sql
SELECT
    t.id,
    t.immatriculation
FROM tracteurs t
WHERE NOT EXISTS (
    SELECT 1
    FROM pannes p
    WHERE p.tracteur_id = t.id
    AND '2026-12-10' BETWEEN p.date_debut AND p.date_fin
);
```

---

## 6. Étape 4 – Salaire des chauffeurs

### Demande 5 – Salaire journalier de chaque chauffeur

Règle appliquée : 20 % si recette journalière ≥ recette minimum, 6 % sinon.

```sql
SELECT
    a.jour,
    c.nom || ' ' || c.prenom AS chauffeur,
    t.immatriculation,
    SUM(i.recette) AS recette_journaliere,
    t.recette_minimum,
    CASE
        WHEN SUM(i.recette) >= t.recette_minimum THEN 20
        ELSE 6
    END AS taux,
    ROUND(
        SUM(i.recette) *
        CASE
            WHEN SUM(i.recette) >= t.recette_minimum THEN 20
            ELSE 6
        END / 100.0,
        2
    ) AS salaire
FROM interventions i
JOIN affectations a ON i.affectation_id = a.id
JOIN tracteurs t ON a.tracteur_id = t.id
JOIN chauffeurs c ON a.chauffeur_id = c.id
GROUP BY a.id, a.jour, c.id, t.id
ORDER BY a.jour, chauffeur;

```

Résultat obtenu :

```text
2026-12-14|Andria Paul|3456 TAA|90000|110000|6|5400.0
2026-12-14|Rabe Michel|2345 TAA|130000|120000|20|26000.0
2026-12-14|Rakoto Jean|1234 TAA|230000|100000|20|46000.0
2026-12-15|Andria Paul|2345 TAA|140000|120000|20|28000.0
2026-12-15|Rabe Michel|1234 TAA|230000|100000|20|46000.0
2026-12-15|Rakoto Jean|3456 TAA|95000|110000|6|5700.0
2026-12-16|Andria Paul|1234 TAA|180000|100000|20|36000.0
2026-12-16|Rakoto Jean|2345 TAA|125000|120000|20|25000.0

```

### Modification des pourcentages

Méthode choisie pour conserver les anciens salaires corrects (historique, date d'effet, autre) : : Nous utilisons une date d'effet dans la table parametres_salaire. Chaque nouvelle modification des pourcentages est enregistrée avec sa date d'application.

Schéma de la table des pourcentages :

```sql
SELECT
    a.jour,
    c.nom || ' ' || c.prenom AS chauffeur,
    t.immatriculation,
    SUM(i.recette) AS recette_journaliere,
    t.recette_minimum,
    CASE
        WHEN SUM(i.recette) >= t.recette_minimum THEN 20
        ELSE 6
    END AS taux,
    ROUND(
        SUM(i.recette) *
        CASE
            WHEN SUM(i.recette) >= t.recette_minimum THEN 20
            ELSE 6
        END / 100.0,
        2
    ) AS salaire
FROM interventions i
JOIN affectations a ON i.affectation_id = a.id
JOIN tracteurs t ON a.tracteur_id = t.id
JOIN chauffeurs c ON a.chauffeur_id = c.id
GROUP BY a.id, a.jour, c.id, t.id
ORDER BY a.jour, chauffeur;

```

Test réalisé (avant et après modification) :

| Chauffeur | Jour | Salaire avant modification | Salaire après modification | Identique pour les anciens jours |
|---|---|---|---|---|
| Rakoto Jean| 2026-12-14| A vérifier| A vérifier| A vérifier|
| Rabe Michel| 2026-12-14| A vérifier| A vérifier| A vérifier|

---

## 7. Étape 5 – Application web (PHP Flight MVC)

### 7.1 Structure du projet

| Élément | Fichier ou dossier |
|---|---|
| Fichier de routes | app/config/routes.php|
| Contrôleurs | app/controllers/CooperativeController.php|
| Modèles ou accès base de données | app/models/CooperativeModel.php|
| Vues | app/views/interventions.php|journalier.php|parametres.php|salaires.php|
| Configuration de la base | app/config/config.php et app/config/services.php|

### 7.2 Pages réalisées

| Page | Route | Contrôleur et méthode | Réalisée (oui, non, partielle) | Responsable |
|---|---|---|---|---|
| Saisie d'une intervention | `/interventions` | `CooperativeController::afficherInterventions()` et `enregistrerIntervention()` | Oui | les deux |
| Liste par jour avec filtre sur la date | `/journalier` | `CooperativeController::afficherJournalier()` | Oui | les deux|
| Salaire journalier et modification des pourcentages | `/salaires` et `/parametres` | `CooperativeController::afficherSalaires()` et `enregistrerParametres()` | Oui | les deux |

### 7.3 Captures d'écran

Ajouter les images dans le dossier `captures/` du dépôt et les référencer :

- Saisie d'une intervention : `![saisie](captures/saisie.png)`
- Liste par jour : `![liste](captures/liste.png)`
- Salaire : `![salaire](captures/salaire.png)`

### 7.4 Fonctionnalités non terminées ou limites connues

-
-

---

## 8. Bonus (si le temps le permet)

### Interventions les plus rentables par jour

```sql

```

### Taux de pannes par mois (en pourcentage, 22 jours de travail par mois)

```sql

```

---

## 9. Usage de l'IA

Lister **chaque** prompt utilisé (assistant IA, moteur de recherche, forum), sans en omettre.

| N° | Heure | Étudiant | Outil | Prompt envoyé (copie intégrale) | Utilisation de la réponse (reprise telle quelle, adaptée, rejetée) |
|---|---|---|---|---|---|
| 1 | | | | | |
| 2 | | | | | |
| 3 | | | | | |

### Exemple de réponse de l'IA corrigée ou rejetée

Décrire un cas où la réponse proposée était fausse ou inadaptée, et la correction apportée :

---

## 10. Bilan

### Fonctionnalités opérationnelles

-

### Points bloquants restants

-

### Apprentissages principaux (3 lignes maximum par étudiant)

- Étudiant 1 :
- Étudiant 2 :

### Déclaration

Nous déclarons que chaque membre du binôme peut expliquer l'ensemble du code et des requêtes rendus.

Signatures (noms) : 
