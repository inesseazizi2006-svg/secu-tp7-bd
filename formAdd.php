<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Ajouter une personne</h2>
        <!-- Formulaire d'insertion (TP7 slides 32 et 44) : POST vers addPerson.php -->
        <form action="addPerson.php" method="POST" class="form_person">
            <!-- Nom : name="valNom", id="form_nom" -->
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" maxlength="20" required>

            <!-- Prénom : name="valPrenom", id="form_prenom" -->
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>

            <!-- Points : name="valPoints", id="form_points" -->
            <label for="form_points">Points:</label>
            <input type="number" step="any" name="valPoints" id="form_points" required>

            <div class="actions">
                <!-- Annuler : retour à index.php sans rien enregistrer (TP7 slide 44) -->
                <a href="index.php" class="btn btn_annuler">Annuler</a>
                <!-- Ajouter : envoi du formulaire -->
                <input type="submit" value="Ajouter" class="btn btn_ajouter">
            </div>
        </form>
    </div>
</body>
</html>
