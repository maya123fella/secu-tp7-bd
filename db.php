<?php
// Connexion au serveur MySQL avec les paramètres imposés dans le TP.
$host = "localhost";
$user = "root";
$password = "";
$database = "db_persons";

$conn = new mysqli($host, $user, $password, $database);

// Vérification de la connexion à la base de données.
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Utilisation de l'encodage UTF-8.
$conn->set_charset("utf8mb4");
?>
