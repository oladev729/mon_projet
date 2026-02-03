<?php
require_once __DIR__ . '/../../backend/config/db.php';
require_once __DIR__ . '/../../backend/models/Produit.php';
require_once __DIR__ . '/../../backend/models/Achat.php';

$pdo = new PDO("mysql:host=localhost;dbname=mon_projet", 'root', '');
$produitModel = new Produit($pdo);
$achatModel = new Achat($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idProduit = $_POST['produit'];
    $montant = $_POST['montant'];
    $dateAchat = $_POST['date_achat'];
    $achatModel->ajouterAchat($idProduit, $montant, $dateAchat);
    header("Location: ../index.php?success=achat_ajoute");
    exit;
}

$produits = $produitModel->getProduits();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Achat</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Ajouter un Achat</h1>
        <form method="POST" class="form-container">
            <label>Produit :</label>
            <select name="produit" required>
                <?php foreach ($produits as $produit): ?>
                    <option value="<?= $produit['id_produit'] ?>"><?= $produit['nom_produit'] ?></option>
                <?php endforeach; ?>
            </select>
            <br>
            <label>Montant :</label>
            <input type="number" name="montant" step="0.01" required>
            <br>
            <label>Date :</label>
            <input type="date" name="date_achat" required>
            <br>
            <button type="submit" class="btn">Ajouter</button>
        </form>
        <a href="../index.php" class="btn-back">Retour à l'accueil</a>
    </div>
</body>
</html>