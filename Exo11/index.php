
<?php
// Initialisation des variables
$persons = [];
$lignes = 0;
$points = 0;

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

    foreach ($persons as $person) {
        $points += $person["points"];
    }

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
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Gestion des personnes</h1>

        <!-- Affichage des données récupérées sous forme de tableau HTML (voir slides 85 et 86) -->
        <table>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
            </tr>

            <?php foreach ($persons as $person) { ?>

                <!-- Affichage des informations de chaque personne (voir slides 84 à 86) -->
                <tr>
                    <td><?= $person["id"] ?></td>
                    <td><?= htmlspecialchars($person["nom"]) ?></td>
                    <td><?= htmlspecialchars($person["prenom"]) ?></td>
                    <td><?= $person["points"] ?></td>
                </tr>

            <?php } ?>

            <!-- Affichage du nombre de personnes et du total des points -->
            <tr class="total">
                <td colspan="2"><?= $lignes ?> personne(s)</td>
                <td colspan="2">Total des points : <?= $points ?></td>
            </tr>

        </table>

        <div class="buttons">

            <a href="formAdd.php" class="add">Ajouter</a>

            <a href="formUpdate.php" class="update">Modifier</a>

            <a href="formDelete.php" class="delete">Supprimer</a>

            <a href="dataJson.php" class="console">Console Tableau</a>

        </div>

    </div>

</body>
</html>
