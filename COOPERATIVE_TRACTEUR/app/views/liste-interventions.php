<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des interventions</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<?php include __DIR__ . '/partials/navigation.php'; ?>
<div class="container">
</header>
<main class="container page-content">
    <div class="page-heading">
        <div>
            <h2>Historique des interventions</h2>
            <p>Consultez toutes les interventions enregistrées.</p>
        </div>
        <a href="/interventions" class="btn btn-primary">+ Nouvelle intervention</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            Intervention enregistrée avec succès !
        </div>
    <?php endif; ?>

    <section class="panel">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Tracteur</th>
                        <th>Chauffeur</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Surface (ha)</th>
                        <th>Recette</th>
                        <th>Gasoil</th>
                        <th>Bénéfice</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($interventions)): ?>

                        <?php foreach ($interventions as $intervention): ?>
                            <tr>
                                <td><?= htmlspecialchars($intervention['jour']) ?></td>
                                <td><?= htmlspecialchars($intervention['immatriculation']) ?></td>
                                <td><?= htmlspecialchars($intervention['chauffeur']) ?></td>
                                <td><?= htmlspecialchars($intervention['date_debut']) ?></td>
                                <td><?= htmlspecialchars($intervention['date_fin']) ?></td>
                                <td><?= number_format($intervention['surface_hectares'], 2, ',', ' ') ?></td>
                                <td><?= number_format($intervention['recette'], 2, ',', ' ') ?></td>
                                <td><?= number_format($intervention['cout_gasoil'], 2, ',', ' ') ?></td>
                                <td><?= number_format($intervention['benefice'], 2, ',', ' ') ?></td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="empty-message">
                                Aucune intervention enregistrée.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </section>
</main>
</body>
</html>