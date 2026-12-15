<?php
    // =================================================================
    // Exercice 16 (Mini-App, TP7 slide 44) - mise à jour d'une personne reçue de formUpdate.php
    // (TP7 slide 37, cours ch5 slides 98-99)
    // =================================================================

    // Récupérer les valeurs du formulaire (cours slide 99)
    $id     = $_POST["valId"];
    $nom    = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = $_POST["valPoints"];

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

    // Construire la requête paramétrée : seule la ligne d'identifiant :id est modifiée (cours slide 99)
    $sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
    $stmt = $pdo->prepare($sql);

    // Exécution de la requête
    $stmt->execute(["id" => $id, "nom" => $nom, "prenom" => $prenom, "points" => $points]);

    // Redirection vers la page d'affichage (TP7 slide 37 étape 3)
    header('Location: index.php');
    exit;
?>
