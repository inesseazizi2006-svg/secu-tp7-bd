<?php
    // =================================================================
    // Exercice 16 (Mini-App, TP7 slide 44) - suppression d'une personne reçue de formDelete.php
    // (TP7 slides 40-41, cours ch5 slide 103)
    // =================================================================

    // Récupérer l'identifiant envoyé par le formulaire (cours slide 103)
    $id = $_POST["valId"];

    // Configuration de la connexion au SGBD
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

    // Création d'une instance de la classe PDO (connexion au SGBD)
    $pdo = new PDO($dsn, $user, $password);

    // Construire la requête paramétrée de suppression (cours slide 103)
    $sql  = "DELETE FROM person WHERE id=:id";
    $stmt = $pdo->prepare($sql);

    // Exécution de la requête
    $stmt->execute(["id" => $id]);

    // Redirection vers la page d'affichage
    header('Location: index.php');
    exit;
?>
