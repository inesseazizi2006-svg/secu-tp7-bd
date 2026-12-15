<?php
    // =================================================================
    // Exercice 16 (Mini-App, TP7 slide 44) - insertion d'une personne reçue de formAdd.php
    // (TP7 slide 33, cours ch5 slides 91 à 93)
    // =================================================================

    // Récupérer les valeurs du formulaire (cours slide 92)
    $nom    = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

    // Configuration de la connexion au SGBD (cours slide 92)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

    // Création d'une instance de la classe PDO (connexion au SGBD)
    $pdo = new PDO($dsn, $user, $password);

    // Construire la requête paramétrée : les :marqueurs évitent l'injection SQL (cours slide 92)
    $sql  = "INSERT INTO person (nom, prenom, points) VALUES(:nom, :prenom, :points)";
    $stmt = $pdo->prepare($sql);

    // Exécution de la requête avec les valeurs du formulaire
    $stmt->execute(["nom" => $nom, "prenom" => $prenom, "points" => $points]);

    // Redirection vers la page d'affichage (TP7 slide 33 étape 3, cours slide 93)
    header('Location: index.php');
    exit;
?>
