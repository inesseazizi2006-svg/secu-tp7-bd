<?php
    // =================================================================
    // Exercice 16 (Mini-App, TP7 slide 44) - bouton "Console Tableau"
    // Affiche le contenu de la table person au format JSON,
    // et l'écrit aussi dans la console du navigateur (comme au TP6).
    // =================================================================

    // Configuration de la connexion au SGBD (cours slides 80-81)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

    // Création d'une instance de la classe PDO (connexion au SGBD)
    $pdo = new PDO($dsn, $user, $password);

    // Lecture de toutes les lignes dans un tableau associatif (cours slides 83-84)
    $stmt    = $pdo->query("SELECT * FROM person ORDER BY id");
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Conversion du tableau PHP en texte JSON lisible (accents conservés)
    $json = json_encode($persons, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Données JSON</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Contenu de la table person (JSON)</h2>
        <!-- Affichage du JSON ; htmlspecialchars protège l'affichage HTML -->
        <pre id="data_json"><?php echo htmlspecialchars($json); ?></pre>

        <div class="actions">
            <!-- Retour : revenir à index.php (TP7 slide 44) -->
            <a href="index.php" class="btn btn_annuler">Retour</a>
        </div>
    </div>

    <script>
        // Écriture des mêmes données dans la console du navigateur (F12)
        const persons = <?php echo $json; ?>;
        console.table(persons);
    </script>
</body>
</html>
