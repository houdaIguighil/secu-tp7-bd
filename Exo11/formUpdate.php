<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   
    <!-- Formulaire envoye vers updatePerson.php avec la methode POST (voir slide 97) -->
    <form action="updatePerson.php" method="POST" class="form-container">

        <!-- Champ Id : name="valId", id="form_id" (voir slide 97) -->
        <div>
            <label for="form_id">id:</label>
            <input type="text" name="valId" id="form_id" required>
        </div>

        <!-- Champ Nom : name="valNom", id="form_nom" (voir slide 97) -->
        <div>
            <label for="form_nom">Nom:</label>
            <input type="text" name="valNom" id="form_nom" required>
        </div>

        <!-- Champ Prenom : name="valPrenom", id="form_prenom" (voir slide 97) -->
        <div>
            <label for="form_prenom">Prénom:</label>
            <input type="text" name="valPrenom" id="form_prenom" required>
        </div>

        <!-- Champ Points : name="valPoints", id="form_points" (voir slide 97) -->
        <div>
            <label for="form_points">Points:</label>
            <input type="text" name="valPoints" id="form_points" required>
        </div>

        <!-- Bouton d'envoi du formulaire (voir slide 97) -->
        <div>
            <button type="submit">Edit</button>
        </div>
    </form>
</body>
</html>