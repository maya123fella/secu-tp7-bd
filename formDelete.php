<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
</head>
<body>
    <!-- Formulaire de suppression envoyé à deletePerson.php avec POST. -->
    <form action="deletePerson.php" method="POST">
        <label for="form_id">ID :</label>
        <input type="number" name="valId" id="form_id" required>

        <button type="submit">Supprimer</button>
        <a href="index.php">Annuler</a>
    </form>
</body>
</html>
