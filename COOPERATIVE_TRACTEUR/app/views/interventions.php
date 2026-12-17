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
<nav class="navbar">
    <div class="container">
        <a href="/interventions" class="navbar-brand">Coopérative Agricole</a>
        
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
                            <div class="mb-3">
                    <label for="parcelle_id" class="form-label">Parcelle</label>
                        <select name="parcelle_id" id="parcelle_id" class="form-select" required>
                            <option value="">Choisir une parcelle</option>

                            <?php foreach ($parcelles as $parcelle): ?>
                                <option value="<?= $parcelle['id'] ?>">
                                    <?= htmlspecialchars($parcelle['nom']) ?>
                                    - <?= htmlspecialchars($parcelle['surface_hectares']) ?> ha
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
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
