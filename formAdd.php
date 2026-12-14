<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter une personne</title>
</head>
<body>
    <!-- Formulaire d'insertion envoyé à addPerson.php avec la méthode POST. -->
    <form action="addPerson.php" method="POST">
        <label for="form_nom">Nom :</label>
        <input type="text" name="valNom" id="form_nom" required>

        <label for="form_prenom">Prénom :</label>
        <input type="text" name="valPrenom" id="form_prenom" required>

        <label for="form_points">Points :</label>
        <input type="number" step="any" name="valPoints" id="form_points" required>

        <button type="submit">Ajouter</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>
