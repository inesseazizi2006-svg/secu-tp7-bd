<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Modifier une personne</h2>
        <!-- Formulaire de mise à jour (TP7 slides 36 et 44) : POST vers updatePerson.php -->
        <form action="updatePerson.php" method="POST" class="form_person">
            <!-- ID de la ligne à modifier : name="valId", id="form_id" -->
            <label for="form_id">ID:</label>
            <input type="number" name="valId" id="form_id" min="1" required>

            <!-- Nouveau nom : name="valNom", id="form_nom" -->
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" maxlength="20" required>

            <!-- Nouveau prénom : name="valPrenom", id="form_prenom" -->
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>

            <!-- Nouveaux points : name="valPoints", id="form_points" -->
            <label for="form_points">Points:</label>
            <input type="number" step="any" name="valPoints" id="form_points" required>

            <div class="actions">
                <!-- Annuler : retour à index.php (TP7 slide 44) -->
                <a href="index.php" class="btn btn_annuler">Annuler</a>
                <!-- Modifier : envoi du formulaire -->
                <input type="submit" value="Modifier" class="btn btn_modifier">
            </div>
        </form>
    </div>
</body>
</html>
