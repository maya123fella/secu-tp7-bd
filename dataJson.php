<?php
// Connexion à la base de données.
require_once "db.php";

// Récupération de toutes les personnes.
$result = $conn->query("SELECT id, nom, prenom, points FROM person ORDER BY id");
$persons = [];
$totalPoints = 0;

// Construction du tableau des personnes et calcul du total des points.
if ($result) {
    while ($person = $result->fetch_assoc()) {
        $persons[] = $person;
        $totalPoints += (float) $person["points"];
    }
}

// Préparation des données demandées au format JSON.
$data = [
    "persons" => $persons,
    "lignes" => count($persons),
    "points" => $totalPoints
];

// Encodage des données en JSON pour leur affichage.
$json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// Fermeture de la connexion à MySQL.
$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <pre><?= htmlspecialchars($json) ?></pre>
        <a href="index.php">Retour</a>
    </main>
</body>
</html>
