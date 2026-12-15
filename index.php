<?php
    // =================================================================
    // Exercice 16 : Mini-App - page principale (TP7 slides 43-44)
    // Lit la table person de db_persons et l'affiche comme dans le TP6.
    // Code de lecture inspiré du cours ch5 slides 80 à 86.
    // =================================================================

    // Configuration de la connexion au SGBD (cours slides 80-81)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

    // Création d'une instance de la classe PDO (connexion au SGBD, cours slide 82)
    $pdo = new PDO($dsn, $user, $password);

    // Lecture de toutes les lignes, triées par id (cours slide 83)
    $stmt = $pdo->query("SELECT * FROM person ORDER BY id");

    // Stockage des résultats dans un tableau associatif (cours slide 84)
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcul du pied de tableau : nombre de lignes et total des points
    $nbLignes    = count($persons);
    $totalPoints = 0;
    foreach ($persons as $p) {
        $totalPoints += $p['points'];
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <!-- Feuille de style commune de la mini-app -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Tableau des personnes (même présentation que le TP6, TP7 slide 43) -->
        <table id="table_persons">
            <thead>
                <tr>
                    <th class="col_num">N°</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th class="col_points">Points</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Une ligne HTML par ligne de la table person (cours slide 86)
                foreach ($persons as $p) {
                ?>
                    <tr>
                        <td class="col_num"><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['nom']); ?></td>
                        <td><?php echo htmlspecialchars($p['prenom']); ?></td>
                        <td class="col_points"><?php echo $p['points']; ?></td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
            <tfoot>
                <!-- Pied : nombre de lignes à gauche, total des points à droite -->
                <tr>
                    <td colspan="2" id="nb_lignes"><?php echo $nbLignes; ?> ligne(s)</td>
                    <td colspan="2" id="total_points">Total point(s)= <?php echo $totalPoints; ?></td>
                </tr>
            </tfoot>
        </table>

        <!-- Barre de boutons : chaque bouton mène à une page (TP7 slide 44) -->
        <div class="actions">
            <a href="dataJson.php"   class="btn btn_console">Console Tableau</a>
            <a href="formDelete.php" class="btn btn_supprimer">Supprimer</a>
            <a href="formUpdate.php" class="btn btn_modifier">Modifier</a>
            <a href="formAdd.php"    class="btn btn_ajouter">Ajouter</a>
        </div>
    </div>
</body>
</html>
