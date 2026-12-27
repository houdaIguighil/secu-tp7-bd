<?php
// Configuration de la connexion (slide 81)
$host     = "localhost";
$user     = "root";
$password = "";            
$dbname   = "db_persons";
$port     = 3306;

// Data Source Name (DSN) du connecteur PDO (slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port;

try {
    // Création d'une instance de PDO : connexion au SGBD (slide 82)
    $pdo = new PDO($dsn, $user, $password);

    // Construction et exécution de la requête (slides 83-84)
    $stmt = $pdo->query("SELECT * FROM person");
}
catch (PDOException $e) {
    // Afficher un message en cas d'erreur
    echo "Erreur lors de l'operation sur la base de donnees.";
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Result:</h1>

     <!-- Affichage sous forme de tableau HTML (slide 85) -->
    <table border="1">
        <?php
        if (isset($stmt)){
        // Parcours des lignes sous forme de tableau associatif (cours ch5, slide 84)
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['nom']); ?></td>
                <td><?php echo htmlspecialchars($row['prenom']); ?></td>
                <td><?php echo htmlspecialchars($row['points']); ?></td>
            </tr>
        <?php
        }
        }
        ?>
    </table>
</body>
</html>
