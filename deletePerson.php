<?php
// Connexion à la base de données.
require_once "db.php";

// Récupération de l'identifiant envoyé par le formulaire.
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["valId"])) {
    $id = (int) $_POST["valId"];

    // Suppression de la personne correspondant à cet identifiant.
    $stmt = $conn->prepare("DELETE FROM person WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

// Redirection vers la liste des personnes après la suppression.
$conn->close();
header("Location: index.php");
exit;
?>
