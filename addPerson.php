<?php
// Connexion à la base de données.
require_once "db.php";

// Récupération des valeurs envoyées par le formulaire avec POST.
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["valNom"], $_POST["valPrenom"], $_POST["valPoints"])) {

    $nom = trim($_POST["valNom"]);
    $prenom = trim($_POST["valPrenom"]);
    $points = (float) $_POST["valPoints"];

    // La structure demandée dans l'exercice 6 ne définit pas AUTO_INCREMENT.
    // On calcule donc le prochain identifiant à partir du plus grand ID existant.
    $resultId = $conn->query("SELECT MAX(id) AS dernier_id FROM person");
    $rowId = $resultId->fetch_assoc();
    $id = ((int) $rowId["dernier_id"]) + 1;

    // Insertion de la nouvelle personne dans la table person.
    $stmt = $conn->prepare("INSERT INTO person (id, nom, prenom, points) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $id, $nom, $prenom, $points);
    $stmt->execute();
    $stmt->close();
}

// Redirection vers la liste des personnes après l'insertion.
$conn->close();
header("Location: index.php");
exit;
?>
