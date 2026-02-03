<?php
require_once __DIR__ . '/../../backend/config/db.php';
require_once __DIR__ . '/../../backend/models/Produit.php';

$pdo = new PDO("mysql:host=localhost;dbname=mon_projet", 'root', '');
$produitModel = new Produit($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomProduit = trim($_POST['nom_produit']);
    if (!empty($nomProduit)) {
        $produitModel->ajouterProduit($nomProduit);
        header("Location: ../index.php?success=produit_ajoute");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Produit</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Ajouter un Produit</h1>
        <form method="POST" class="form-container">
            <label for="nom_produit">Nom du Produit :</label>
            <input type="text" id="nom_produit" name="nom_produit" required>
            <button type="submit" class="btn">Ajouter</button>
        </form>
        <a href="../index.php" class="btn-back">Retour à l'accueil</a>
    </div>
</body>
</html>