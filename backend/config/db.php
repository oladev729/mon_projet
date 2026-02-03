<?php
$host = 'localhost';
$dbname = 'mon_projet';      // Nom de votre base de données
$user = 'root';              // Utilisateur par défaut XAMPP
$password = '';              // Mot de passe par défaut XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>