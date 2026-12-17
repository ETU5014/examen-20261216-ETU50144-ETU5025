<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taux de panne mensuel</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="container py-4">
    <h2>Taux de panne mensuel par tracteur</h2>
    <nav class="mb-4">
        <a href="/interventions">Interventions</a> |
        <a href="/journalier">Activités</a> |
        <a href="/benefices">Bénéfices</a> |
        <a href="/disponibilite">Disponibilité</a>
        
    </nav>
    <form method="GET" action="/bilan-mensuel" class="card card-body mb-4">
        <label class="form-label">Mois</label>
        <input type="month" name="mois" class="form-control mb-3"
               value="<?= htmlspecialchars($mois) ?>" required>
        <button class="btn btn-primary">Calculer</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Tracteur</th>
                <th>Jours de panne</th>
                <th>Taux de panne</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bilan as $tracteur): ?>
                <tr>
                    <td><?= htmlspecialchars($tracteur['immatriculation']) ?></td>
                    <td><?= $tracteur['jours_panne'] ?></td>
                    <td><?= number_format((float)$tracteur['taux_panne'], 2, ',', ' ') ?> %</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="text-muted">Calcul basé sur 22 jours ouvrables par mois.</p>
</div>
</body>
</html>
