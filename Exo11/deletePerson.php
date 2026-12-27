<?php

// Recuperer la valeur envoyee par le formulaire (voir slide 103)
$id = $_POST["valId"];

// Configuration de la connexion au SGBD (voir slide 103)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) (voir slide 103)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

try{
    // Connexion MySQL : creation d'une instance de PDO (voir slide 103)
    $pdo = new PDO($dsn, $user, $password);

    // Construction de la requete parametree DELETE (voir slide 103)
    $sql  = "DELETE FROM person WHERE id=:id";
    $stmt = $pdo->prepare($sql);

    // Execution de la requete avec l'id recu (voir slide 103)
    $stmt->execute(["id"=>$id]);

    // Redirection vers persons.php apres la suppression (voir slide 103)
    header('Location: index.php');
    exit;
}
catch(PDOException $e) {
    // Afficher un message en cas d'erreur
    echo "Erreur lors de l'operation sur la base de donnees.";
}
?>