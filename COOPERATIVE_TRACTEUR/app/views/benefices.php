<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bénéfices</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="container py-4">
    <h2>Rapport des bénéfices</h2>

    <nav class="mb-4">
        <a href="/interventions">Interventions</a> |
        <a href="/journalier">Activités</a> |
        <a href="/salaires">Salaires</a> |
        <a href="/disponibilite">Disponibilité</a> |
        <a href="/bilan-mensuel">Bilan mensuel</a>
    </nav>

    <h4>Bénéfice par tracteur</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Tracteur</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tracteurs as $tracteur): ?>
                <tr>
                    <td><?= htmlspecialchars($tracteur['immatriculation']) ?></td>
                    <td><?= number_format((float)$tracteur['recette_totale'], 0, ',', ' ') ?></td>
                    <td><?= number_format((float)$tracteur['gasoil_total'], 0, ',', ' ') ?></td>
                    <td><?= number_format((float)$tracteur['benefice_total'], 0, ',', ' ') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h4 class="mt-4">Bénéfice par jour</h4>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Jour</th>
                <th>Recette</th>
                <th>Gasoil</th>
                <th>Bénéfice</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($jours as $jour): ?>
                <tr>
                    <td><?= htmlspecialchars($jour['jour']) ?></td>
                    <td><?= number_format((float)$jour['recette_totale'], 0, ',', ' ') ?></td>
                    <td><?= number_format((float)$jour['gasoil_total'], 0, ',', ' ') ?></td>
                    <td><?= number_format((float)$jour['benefice_total'], 0, ',', ' ') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
