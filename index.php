<?php
// Inclusion du fichier qui établit la connexion à MySQL.
require_once "db.php";

// Récupération de toutes les personnes enregistrées dans la table person.
$sql = "SELECT id, nom, prenom, points FROM person ORDER BY id";
$result = $conn->query($sql);

// Initialisation des variables de résumé.
$lignes = 0;
$totalPoints = 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <table>
            <thead>
                <tr>
                    <th class="col_number">N°</th>
                    <th class="col_text">Nom</th>
                    <th class="col_text">Prénom</th>
                    <th class="col_number">Points</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Parcours des résultats pour afficher chaque personne.
                if ($result && $result->num_rows > 0):
                    while ($person = $result->fetch_assoc()):
                        $lignes++;
                        $totalPoints += (float) $person['points'];
                ?>
                    <tr>
                        <td class="col_number"><?= (int) $person['id'] ?></td>
                        <td class="col_text"><?= htmlspecialchars($person['nom']) ?></td>
                        <td class="col_text"><?= htmlspecialchars($person['prenom']) ?></td>
                        <td class="col_number"><?= htmlspecialchars((string) $person['points']) ?></td>
                    </tr>
                <?php
                    endwhile;
                endif;
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" id="p1"><?= $lignes ?> ligne(s)</td>
                    <td colspan="2" id="p3">Total point(s) = <?= $totalPoints ?></td>
                </tr>
            </tfoot>
        </table>

        <div class="actions">
            <a class="button console" href="dataJson.php">Console Tableau</a>
            <a class="button delete" href="formDelete.php">Supprimer</a>
            <a class="button update" href="formUpdate.php">Modifier</a>
            <a class="button add" href="formAdd.php">Ajouter</a>
        </div>
    </main>
</body>
</html>
<?php
// Fermeture de la connexion à MySQL.
$conn->close();
?>
