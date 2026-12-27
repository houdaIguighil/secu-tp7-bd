<?php
// Recuperer les valeurs envoyees par le formulaire (voir slide 99)
$id     = $_POST["valId"];
$nom    = $_POST["valNom"];
$prenom = $_POST["valPrenom"];
$points = (float) $_POST["valPoints"];   // conversion en nombre (voir slide 62 du cours PHP)

// Configuration de la connexion au SGBD (voir slide 99)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) (voir slide 99)
$dsn = "mysql:host=".$host.";dbname=".$dbname.";port=".$port;

try{
    // Connexion MySQL : creation d'une instance de PDO (voir slide 99)
    $pdo = new PDO($dsn, $user, $password);

    // Construction de la requete parametree UPDATE (voir slide 99)
    $sql  = "UPDATE person SET nom=:nom, prenom=:prenom, points=:points WHERE id=:id";
    $stmt = $pdo->prepare($sql);

    // Execution de la requete avec les valeurs recues (voir slide 99)
    $stmt->execute(["id"=>$id, "nom"=>$nom, "prenom"=>$prenom, "points"=>$points]);

    // Redirection vers persons.php apres la mise a jour (voir slide 99)
    header('Location: index.php');
    exit;
}
catch (PDOException $e) {
    echo "Erreur lors de la mise a jour de la personne.";
}
?>