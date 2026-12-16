
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paramètres des salaires</title>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/interventions">Coopérative Tracteurs</a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="/interventions">Interventions</a>
            <a class="nav-link" href="/journalier">Activités</a>
            <a class="nav-link" href="/salaires">Salaires</a>
            <a class="nav-link active" href="/parametres">Paramètres</a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Modifier les pourcentages de salaire</h4>
                </div>

                <div class="card-body p-4">

                    <?php if (isset($_GET['success'])) { ?>
                        <div class="alert alert-success">
                            Pourcentages enregistrés avec succès.
                        </div>
                    <?php } ?>

                    <?php if (isset($_GET['error'])) { ?>
                        <div class="alert alert-danger">
                            Erreur lors de l'enregistrement.
                        </div>
                    <?php } ?>

                    <form method="POST" action="/parametres">

                        <div class="mb-3">
                            <label class="form-label">Pourcentage bas (%) :</label>
                            <input type="number" name="taux_bas" min="0" max="100"
                                   class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pourcentage haut (%) :</label>
                            <input type="number" name="taux_haut" min="0" max="100"
                                   class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Date d'effet :</label>
                            <input type="date" name="date_effet" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Enregistrer les paramètres
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
