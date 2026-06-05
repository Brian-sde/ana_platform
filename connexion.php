<?php
// Informations de connexion à XAMPP
$host = "localhost";
$user = "root";      // Par défaut sur XAMPP
$password = "";      // Par défaut vide sur XAMPP
$dbname = "magasin"; // Le nom de ta base de données

try {
    // Création de la connexion avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    
    // Configuration pour afficher les erreurs SQL si devaient survenir
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la connexion échoue, on affiche l'erreur
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>