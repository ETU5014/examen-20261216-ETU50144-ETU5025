
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enregistrer une intervention</title>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/interventions">Coopérative Tracteurs</a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link active" href="/interventions">Interventions</a>
            <a class="nav-link" href="/journalier">Activités</a>
            <a class="nav-link" href="/salaires">Salaires</a>
            <a class="nav-link" href="/parametres">Paramètres</a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Enregistrer une intervention</h4>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="/enregistrer-intervention">

                        <div class="mb-3">
                            <label class="form-label">Date :</label>
                            <input type="date" name="jour" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ID du tracteur :</label>
                            <select name="tracteur_id" class="form-select" required><option value="">Choisir un tracteur</option><?php foreach ($tracteurs as $tracteur): ?><option value="<?= $tracteur['id'] ?>"><?= htmlspecialchars($tracteur['immatriculation']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ID du chauffeur :</label>
                        <select name="chauffeur_id" class="form-select" required>
                            <option value="">Choisir un chauffeur</option>
                            <?php foreach ($chauffeurs as $chauffeur): ?>
                            <option value="<?= $chauffeur['id'] ?>">
                            <?= htmlspecialchars($chauffeur['nom'] . ' ' . $chauffeur['prenom']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date et heure de début :</label>
                            <input type="datetime-local" name="date_debut" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date et heure de fin :</label>
                            <input type="datetime-local" name="date_fin" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Surface (hectares) :</label>
                            <input type="number" name="surface_hectares" step="0.01" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Recette (Ar) :</label>
                            <input type="number" name="recette" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Coût du gasoil (Ar) :</label>
                            <input type="number" name="cout_gasoil" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Enregistrer l'intervention
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</body>
</html>
