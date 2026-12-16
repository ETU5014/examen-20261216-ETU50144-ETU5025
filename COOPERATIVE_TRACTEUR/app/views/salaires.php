
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Salaires journaliers</title>
</head>
<body>

    <h2>Consulter les salaires journaliers</h2>

    <form method="GET" action="/salaires">

        <div>
            <label>Choisir une date :</label>
            <input type="date" name="jour" required>
        </div>

        <div>
            <button type="submit">Rechercher</button>
        </div>

    </form>

    <?php if (!empty($salaires)) { ?>

        <h3>Résultats du <?= htmlspecialchars($jour) ?></h3>

        <table border="1">
            <tr>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Recette</th>
                <th>Bénéfice</th>
                <th>Taux appliqué</th>
                <th>Salaire</th>
            </tr>

            <?php foreach ($salaires as $s) { ?>
                <tr>
                    <td><?= htmlspecialchars($s['immatriculation']) ?></td>
                    <td><?= htmlspecialchars($s['chauffeur']) ?></td>
                    <td><?= $s['recette'] ?> Ar</td>
                    <td><?= $s['benefice'] ?> Ar</td>
                    <td><?= $s['taux_applique'] ?> %</td>
                    <td><?= $s['montant_salaire'] ?> Ar</td>
                </tr>
            <?php } ?>

        </table>

    <?php } elseif ($jour != '') { ?>

        <p>Aucun salaire trouvé pour cette date.</p>

    <?php } ?>

    <hr>

    <a href="/interventions">Interventions</a>
    <a href="/journalier">Activités journalières</a>
    <a href="/parametres">Paramètres</a>

</body>
</html>
