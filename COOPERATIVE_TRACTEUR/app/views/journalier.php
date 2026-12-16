
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Activités journalières</title>
</head>
<body>

    <h2>Consulter les activités journalières</h2>

    <form method="GET" action="/journalier">

        <div>
            <label>Choisir une date :</label>
            <input type="date" name="jour" required>
        </div>

        <div>
            <button type="submit">Rechercher</button>
        </div>

    </form>

    <?php if (!empty($activites)) { ?>

        <h3>Résultats du <?= htmlspecialchars($jour) ?></h3>

        <table border="1">
            <tr>
                <th>Tracteur</th>
                <th>Chauffeur</th>
                <th>Surface</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>

            <?php foreach ($activites as $a) { ?>
                <tr>
                    <td><?= htmlspecialchars($a['immatriculation']) ?></td>
                    <td><?= htmlspecialchars($a['chauffeur']) ?></td>
                    <td><?= $a['surface'] ?> ha</td>
                    <td><?= $a['recette'] ?> Ar</td>
                    <td><?= $a['gasoil'] ?> Ar</td>
                    <td><?= $a['benefice'] ?> Ar</td>
                </tr>
            <?php } ?>
        </table>

        <h3>Interventions les plus rentables</h3>

        <table border="1">
            <tr>
                <th>Tracteur</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>

            <?php foreach ($rentables as $r) { ?>
                <tr>
                    <td><?= htmlspecialchars($r['immatriculation']) ?></td>
                    <td><?= $r['recette'] ?> Ar</td>
                    <td><?= $r['cout_gasoil'] ?> Ar</td>
                    <td><?= $r['benefice'] ?> Ar</td>
                </tr>
            <?php } ?>
        </table>

    <?php } elseif ($jour != '') { ?>

        <p>Aucune activité trouvée pour cette date.</p>

    <?php } ?>

    <hr>

    <a href="/interventions">Interventions</a>
    <a href="/salaires">Salaires</a>
    <a href="/parametres">Paramètres</a>

</body>
</html>
