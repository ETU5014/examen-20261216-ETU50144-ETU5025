
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paramètres des salaires</title>
</head>
<body>

    <h2>Modifier les pourcentages de salaire</h2>

    <form method="POST" action="/parametres">

        <div>
            <label>Pourcentage bas (%) :</label>
            <input type="number" name="taux_bas" min="0" max="100" required>
        </div>

        <div>
            <label>Pourcentage haut (%) :</label>
            <input type="number" name="taux_haut" min="0" max="100" required>
        </div>

        <div>
            <label>Date d'effet :</label>
            <input type="date" name="date_effet" required>
        </div>

        <div>
            <button type="submit">Enregistrer</button>
        </div>

    </form>

    <?php if (isset($_GET['success'])) { ?>
        <p>Pourcentages enregistrés avec succès.</p>
    <?php } ?>

    <?php if (isset($_GET['error'])) { ?>
        <p>Erreur lors de l'enregistrement.</p>
    <?php } ?>

    <hr>

    <a href="/interventions">Interventions</a>
    <a href="/journalier">Activités journalières</a>
    <a href="/salaires">Salaires</a>

</body>
</html>
