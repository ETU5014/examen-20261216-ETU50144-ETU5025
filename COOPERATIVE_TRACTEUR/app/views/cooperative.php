<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Coopérative de Livraison</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="bi bi-bicycle me-2"></i>COOPÉRATIVE</a>
        <span class="text-white-50"><i class="bi bi-speedometer2 me-1"></i>Administration</span>
    </div>
</nav>

<div class="container">
    <!-- WELCOME SECTION -->
    <div class="hero">
        <div class="row align-items-center">
            <div class="col-md-8">
                <p class="text-white-50 mb-2">TABLEAU DE BORD</p>
                <h1>Bienvenue !</h1>
                <p class="mb-0">Gérez facilement les dépôts, les motos,les livreurs et les zones de livraison.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <i class="bi bi-truck hero-icon"></i>
            </div>
        </div>
    </div>
    <!-- STATISTICS -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Dépôts</p>
                        <h3 class="fw-bold mb-0"><?= count($depots) ?></h3>
                    </div>
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-building"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Motos</p>
                        <h3 class="fw-bold mb-0"><?= count($motos) ?></h3>
                    </div>
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-bicycle"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Livreurs</p>
                        <h3 class="fw-bold mb-0"><?= count($livreurs) ?></h3>
                    </div>
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-1">Zones</p>
                        <h3 class="fw-bold mb-0"><?= count($zones) ?></h3>
                    </div>
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- DEPOTS -->
    <div class="section-card">

        <div class="section-header">
            <h5>
                <i class="bi bi-building text-primary me-2"></i>Liste des dépôts
            </h5>
            <span class="badge bg-primary"><?= count($depots) ?> dépôts</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Adresse</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($depots as $depot) { ?>
                        <tr>
                            <td>
                                <span class="id-badge"><?= htmlspecialchars((string)$depot['ID']) ?></span>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars((string)$depot['NOM']) ?></td>
                            <td><?= htmlspecialchars((string)$depot['ADRESSE']) ?></td>
                        </tr>
                    <?php } ?>

                    <?php if (empty($depots)) { ?>
                        <tr>
                            <td colspan="3" class="empty-message">Aucun dépôt enregistré.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- MOTOS -->
    <div class="section-card">
        <div class="section-header">
            <h5><i class="bi bi-bicycle text-success me-2"></i>Liste des motos</h5>
            <span class="badge bg-success"><?= count($motos) ?> motos</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Immatriculation</th>
                        <th>Marque</th>
                        <th>Modèle</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($motos as $moto) { ?>
                        <tr>
                            <td>
                                <span class="id-badge"><?= htmlspecialchars((string)$moto['ID']) ?></span>
                            </td>
                            <td>
                                <span class="badge bg-dark"><?= htmlspecialchars((string)$moto['IMMATRICULATION']) ?></span>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars((string)$moto['MARQUE']) ?></td>
                            <td><?= htmlspecialchars((string)$moto['MODELE']) ?></td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($motos)) { ?>
                        <tr>
                            <td colspan="4" class="empty-message">Aucune moto enregistrée.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- LIVREURS -->
    <div class="section-card">
        <div class="section-header">
            <h5>
                <i class="bi bi-person-badge text-warning me-2"></i>
                Liste des livreurs
            </h5>
            <span class="badge bg-warning text-dark"><?= count($livreurs) ?> livreurs</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Téléphone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($livreurs as $livreur) { ?>
                        <tr>
                            <td>
                                <span class="id-badge"><?= htmlspecialchars((string)$livreur['ID']) ?></span>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars((string)$livreur['NOM']) ?></td>
                            <td><?= htmlspecialchars((string)$livreur['PRENOM']) ?></td>
                            <td>
                                <i class="bi bi-telephone text-secondary me-2"></i>
                                <?= htmlspecialchars((string)$livreur['TELEPHONE']) ?>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (empty($livreurs)) { ?>
                        <tr>
                            <td colspan="4" class="empty-message">Aucun livreur enregistré.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ZONES -->
    <div class="section-card">

        <div class="section-header">
            <h5>
                <i class="bi bi-geo-alt text-info me-2"></i>
                Liste des zones
            </h5>
            <span class="badge bg-info text-dark"><?= count($zones) ?> zones</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Distance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($zones as $zone) { ?>
                        <tr>
                            <td>
                                <span class="id-badge"><?= htmlspecialchars((string)$zone['ID']) ?></span>
                            </td>
                            <td class="fw-semibold"><?= htmlspecialchars((string)$zone['NOM']) ?></td>
                            <td>
                                <span class="badge bg-info-subtle text-info">
                                    <?= htmlspecialchars((string)$zone['DISTANCE_KM']) ?> km
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if (empty($zones)) { ?>
                        <tr>
                            <td colspan="3" class="empty-message">Aucune zone enregistrée.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<!-- FOOTER -->
<footer>
    <div class="container">
        <i class="bi bi-bicycle me-1"></i>Coopérative de Livraison &copy; <?= date('Y') ?>
        <br>
        <span>Gestion des opérations de livraison</span>
    </div>
</footer>
<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>