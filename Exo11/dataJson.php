
<?php

try {

    // Connexion à la base de données avec PDO (voir slides 80 à 82)
    $pdo = new PDO(
        "mysql:host=localhost;port=3306;dbname=db_persons;charset=utf8mb4",
        "root",
        ""
    );

    // Construction et exécution de la requête SQL SELECT (voir slide 83)
    $sql = "SELECT * FROM person";
    $stmt = $pdo->query($sql);

    // Récupération des résultats sous forme de tableau associatif (voir slide 84)
    $persons = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calcul du nombre de personnes et du total des points
    // Parcours des données récupérées (voir slide 84)
    $lignes = count($persons);
    $points = 0;

    foreach ($persons as $person) {
        $points += $person["points"];
    }

    // Préparation des données à convertir au format JSON
    $data = [
        "persons" => $persons,
        "lignes" => $lignes,
        "points" => $points
    ];

    // Conversion du tableau PHP en chaîne de caractères JSON
    // (Fonctionnalité JSON non détaillée dans les slides du cours)
    $json = json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    // Affichage d'un message en cas d'erreur de connexion ou de récupération
    echo "Erreur de connexion ou de récupération des données.";
    exit;

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Contenu du tableau</h1>

    <!-- Affichage du contenu JSON dans la page HTML -->
    <pre><?= htmlspecialchars($json) ?></pre>

    <!-- Lien permettant de retourner à la page principale -->
    <a href="index.php">Retour</a>

</body>
</html>
