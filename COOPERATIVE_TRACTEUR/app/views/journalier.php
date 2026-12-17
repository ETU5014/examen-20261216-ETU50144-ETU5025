<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Activités journalières</title>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<nav class="navbar">
    <div class="container">
        <a href="/interventions" class="navbar-brand">
            Coopérative Agricole
        </a>

        <div class="navbar-nav">
            <a href="/interventions" class="nav-link">Interventions</a>
            <a href="/liste-interventions" class="nav-link">Historique</a>
            <a href="/journalier" class="nav-link">Activités</a>
            <a href="/salaires" class="nav-link">Salaires</a>
            <a href="/benefices" class="nav-link">Bénéfices</a>
            <a href="/bilan-mensuel" class="nav-link">Bilan mensuel</a>
        </div>
    </div>
</nav>


<div class="container py-5">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Consulter les activités journalières</h4>
        </div>

        <div class="card-body">

            <form method="GET" action="/journalier">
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
    <?php if (!empty($activites)) { ?>
        <h4 class="mb-3">
            Résultats du <?= htmlspecialchars($jour ?? '') ?>
        </h4>
        <div class="table-responsive mb-5">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Tracteur</th>
                        <th>Chauffeur</th>
                        <th>Surface</th>
                        <th>Recette</th>
                        <th>Gasoil</th>
                        <th>Bénéfice</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($activites as $a) { ?>
                        <tr>
                            <td><?= htmlspecialchars($a['immatriculation']) ?></td>
                            <td><?= htmlspecialchars($a['chauffeur']) ?></td>
                            <td><?= $a['surface'] ?> ha</td>
                            <td><?= $a['recette'] ?> Ar</td>
                            <td><?= $a['gasoil'] ?> Ar</td>
                            <td class="fw-bold text-success"><?= $a['benefice'] ?> Ar</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <h4 class="mb-3">Interventions les plus rentables</h4>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>Tracteur</th>
                        <th>Recette</th>
                        <th>Gasoil</th>
                        <th>Bénéfice</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($rentables as $r) { ?>
                        <tr>
                            <td><?= htmlspecialchars($r['immatriculation']) ?></td>
                            <td><?= $r['recette'] ?> Ar</td>
                            <td><?= $r['cout_gasoil'] ?> Ar</td>
                            <td class="fw-bold text-success"><?= $r['benefice'] ?> Ar</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } elseif (($jour ?? '') != '') { ?>
        <div class="alert alert-warning">
            Aucune activité trouvée pour cette date.
        </div>
    <?php } ?>
</div>
</body>
</html>
