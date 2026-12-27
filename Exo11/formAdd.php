<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Formulaire envoye vers addPerson.php avec la methode POST (voir slide 90) -->
    <form action="addPerson.php" method="POST" class="form-container">

        <!-- Champ Nom : name="valNom", id="form_nom" (voir slide 90) -->
        <div>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" required>
        </div>

        <!-- Champ Prenom : name="valPrenom", id="form_prenom" (voir slide 90) -->
        <div>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" required>
        </div>

        <!-- Champ Points : name="valPoints", id="form_points" (voir slide 90) -->
        <div>
            <label for="form_points">Points:</label>
            <input type="number" name="valPoints" id="form_points" required>
        </div>

        <!-- Bouton d'envoi du formulaire (voir slide 90) -->
        <div>
            <button type="submit">Insérer</button>
        </div>
    </form>
</body>
</html>