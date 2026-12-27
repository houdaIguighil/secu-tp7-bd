<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Formulaire envoye vers deletePerson.php avec la methode POST (voir slide 102) -->
    <form action="deletePerson.php" method="POST" class="form-container">

        <!-- Champ Id : name="valId", id="form_id" (voir slide 102) -->
        <div>
            <label for="form_id">id:</label>
            <input type="number" name="valId" id="form_id" required>
        </div>

        <!-- Bouton d'envoi du formulaire (voir slide 102) -->
        <div>
            <button type="submit">Supprimer</button>
        </div>
    </form>
</body>
</html>