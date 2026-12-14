<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une personne</title>
</head>
<body>
    <!-- Formulaire de mise à jour envoyé à updatePerson.php avec POST. -->
    <form action="updatePerson.php" method="POST">
        <label for="form_id">ID :</label>
        <input type="number" name="valId" id="form_id" required>

        <label for="form_nom">Nom :</label>
        <input type="text" name="valNom" id="form_nom" required>

        <label for="form_prenom">Prénom :</label>
        <input type="text" name="valPrenom" id="form_prenom" required>

        <label for="form_points">Points :</label>
        <input type="number" step="any" name="valPoints" id="form_points" required>

        <button type="submit">Modifier</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>
