<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salaires journaliers</title>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<?php include __DIR__ . '/partials/navigation.php'; ?>
<div class="container py-5">

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h4 class="mb-0">Consulter les salaires journaliers</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="/salaires">
                <div class="row align-items-end">

                    <div class="col-md-8 mb-3">
                        <label class="form-label">Choisir une date :</label>
                        <input type="date" name="jour" class="form-control" required
                               value="<?= htmlspecialchars($jour ?? '') ?>">
                    </div>

                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Rechercher
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
    <?php if (!empty($salaires)) { ?>

        <h4 class="mb-3">
            Résultats du <?= htmlspecialchars($jour ?? '') ?>
        </h4>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">

                <thead>
                    <tr>
                        <th>Tracteur</th>
                        <th>Chauffeur</th>
                        <th>Recette</th>
                        <th>Bénéfice</th>
                        <th>Taux appliqué</th>
                        <th>Salaire</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($salaires as $s) { ?>
                        <tr>
                            <td><?= htmlspecialchars($s['immatriculation']) ?></td>
                            <td><?= htmlspecialchars($s['chauffeur']) ?></td>
                            <td><?= $s['recette'] ?> Ar</td>
                            <td><?= $s['benefice'] ?> Ar</td>
                            <td><?= $s['taux_applique'] ?> %</td>
                            <td class="fw-bold text-success">
                                <?= $s['montant_salaire'] ?> Ar
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>
    <?php } elseif (($jour ?? '') != '') { ?>
        <div class="alert alert-warning">
            Aucun salaire trouvé pour cette date.
        </div>
    <?php } ?>
</div>
</body>
</html>