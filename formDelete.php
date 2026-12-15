<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Supprimer une personne</h2>
        <!-- Formulaire de suppression (TP7 slides 40 et 44) : POST vers deletePerson.php -->
        <form action="deletePerson.php" method="POST" class="form_person">
            <!-- ID de la ligne à supprimer : name="valId", id="form_id" -->
            <label for="form_id">ID:</label>
            <input type="number" name="valId" id="form_id" min="1" required>

            <div class="actions">
                <!-- Annuler : retour à index.php (TP7 slide 44) -->
                <a href="index.php" class="btn btn_annuler">Annuler</a>
                <!-- Supprimer : envoi du formulaire -->
                <input type="submit" value="Supprimer" class="btn btn_supprimer">
            </div>
        </form>
    </div>
</body>
</html>
