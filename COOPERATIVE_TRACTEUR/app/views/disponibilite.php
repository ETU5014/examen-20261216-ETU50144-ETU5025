<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Disponibilité des tracteurs</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<div class="container py-4">
    <h2>Disponibilité des tracteurs</h2>
    <nav class="mb-4">
        <a href="/interventions">Interventions</a> |
        <a href="/liste-interventions">Historique</a> |
        <a href="/journalier">Activités</a> |
        <a href="/salaires">Salaires</a> |
        <a href="/benefices">Bénéfices</a> |
        <a href="/bilan-mensuel">Bilan mensuel</a>
    </nav>

    <form method="GET" action="/disponibilite" class="card card-body mb-4">
        <label class="form-label">Date à vérifier</label>
        <input type="date" name="date" class="form-control mb-3"
               value="<?= htmlspecialchars($date) ?>" required>
        <button class="btn btn-primary">Vérifier</button>
    </form>

    <?php if ($date != ''): ?>
        <h4>Résultats du <?= htmlspecialchars($date) ?></h4>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Tracteur</th>
                    <th>Marque</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tracteurs as $tracteur): ?>
                    <tr>
                        <td><?= htmlspecialchars($tracteur['immatriculation']) ?></td>
                        <td><?= htmlspecialchars($tracteur['marque']) ?></td>
                        <td>
                            <?php if ($tracteur['disponible']): ?>
                                <span class="badge bg-success">Disponible</span>
                            <?php else: ?>
                                <span class="badge bg-danger">En panne</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
