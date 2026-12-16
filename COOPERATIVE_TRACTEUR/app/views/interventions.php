
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrer une intervention</title>
</head>
<body>

    <h2>Enregistrer une intervention</h2>

    <form method="POST" action="/enregistrer-intervention">

        <div>
            <label>Date :</label>
            <input type="date" name="jour" required>
        </div>

        <div>
            <label>ID du tracteur :</label>
            <input type="number" name="tracteur_id" required>
        </div>

        <div>
            <label>ID du chauffeur :</label>
            <input type="number" name="chauffeur_id" required>
        </div>

        <div>
            <label>Date et heure de début :</label>
            <input type="datetime-local" name="date_debut" required>
        </div>

        <div>
            <label>Date et heure de fin :</label>
            <input type="datetime-local" name="date_fin" required>
        </div>

        <div>
            <label>Surface (hectares) :</label>
            <input type="number" name="surface_hectares" step="0.01" required>
        </div>

        <div>
            <label>Recette (Ar) :</label>
            <input type="number" name="recette" required>
        </div>

        <div>
            <label>Coût du gasoil (Ar) :</label>
            <input type="number" name="cout_gasoil" required>
        </div>

        <div>
            <button type="submit">Enregistrer</button>
        </div>

    </form>

    <hr>

    <a href="/journalier">Activités journalières</a>
    <a href="/salaires">Salaires</a>
    <a href="/parametres">Paramètres</a>

</body>
</html>
