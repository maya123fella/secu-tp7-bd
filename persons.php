<?php
// Connexion à la base de données db_persons.
require_once "db.php";

// Sélection du contenu de la table person pour l'exercice 12.
$sql = "SELECT id, nom, prenom, points FROM person";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des personnes</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Affichage de chaque ligne retournée par la requête SELECT.
            if ($result && $result->num_rows > 0):
                while ($person = $result->fetch_assoc()):
            ?>
                <tr>
                    <td><?= (int) $person['id'] ?></td>
                    <td><?= htmlspecialchars($person['nom']) ?></td>
                    <td><?= htmlspecialchars($person['prenom']) ?></td>
                    <td><?= htmlspecialchars((string) $person['points']) ?></td>
                </tr>
            <?php
                endwhile;
            endif;
            ?>
        </tbody>
    </table>
</body>
</html>
<?php
// Fermeture de la connexion.
$conn->close();
?>
