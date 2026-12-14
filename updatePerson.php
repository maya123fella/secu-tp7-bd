<?php
// Connexion à la base de données.
require_once "db.php";

// Récupération des données envoyées par le formulaire de mise à jour.
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && isset($_POST["valId"], $_POST["valNom"], $_POST["valPrenom"], $_POST["valPoints"])) {

    $id = (int) $_POST["valId"];
    $nom = trim($_POST["valNom"]);
    $prenom = trim($_POST["valPrenom"]);
    $points = (float) $_POST["valPoints"];

    // Mise à jour de la personne dont l'identifiant correspond à valId.
    $stmt = $conn->prepare("UPDATE person SET nom = ?, prenom = ?, points = ? WHERE id = ?");
    $stmt->bind_param("ssdi", $nom, $prenom, $points, $id);
    $stmt->execute();
    $stmt->close();
}

// Redirection vers la liste des personnes après la mise à jour.
$conn->close();
header("Location: index.php");
exit;
?>
