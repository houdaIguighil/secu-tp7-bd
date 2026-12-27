<?php

    // Recuperer les valeurs envoyees par le formulaire (voir slide 92)
    $nom    = $_POST["valNom"];
    $prenom = $_POST["valPrenom"];
    $points = (float) $_POST["valPoints"];   

    // Configuration de la connexion au SGBD (voir slide 92)
    $host     = "localhost";
    $user     = "root";
    $password = "";
    $dbname   = "db_persons";
    $port     = 3306;

    // Data Source Name (DSN) (voir slide 92)
    $dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

    try {
        // Connexion MySQL : creation d'une instance de PDO (voir slide 92)
        $pdo = new PDO($dsn, $user, $password);

        // Le formulaire n'envoie pas d'id : on cherche le plus grand id existant (voir slides 83-84)
        $stmt = $pdo->query("SELECT MAX(id) AS maxid FROM person");
        $row  = $stmt->fetch(PDO::FETCH_ASSOC);

        // Le nouvel id est le plus grand id + 1
        $id = $row["maxid"] + 1;

        // Construction de la requete parametree (voir slide 92)
        $sql  = "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)";
        $stmt = $pdo->prepare($sql);

        // Execution de la requete avec les valeurs recues (voir slide 92)
        $stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

        // Redirection vers persons.php apres l'insertion (voir slide 93)
        header('Location: index.php');
        exit;
    }
    catch (PDOException $e) {
            // Afficher un message en cas d'erreur
            echo "Erreur lors de l'operation sur la base de donnees.";
}
?>