<?php
require_once __DIR__ . '/../backend/config/db.php';
require_once __DIR__ . '/../backend/models/Achat.php';
require_once __DIR__ . '/../backend/services/StatsService.php';
require_once __DIR__ . '/../backend/services/BilanService.php';

$pdo = new PDO("mysql:host=localhost;dbname=mon_projet", 'root', '');
$achatModel = new Achat($pdo);
$statsService = new StatsService($pdo);
$bilanService = new BilanService($pdo);

$sort = $_GET['sort'] ?? 'date_desc';
switch ($sort) {
    case 'date_asc':
        $historique = $achatModel->getHistorique("ORDER BY a.date_achat ASC");
        break;
    case 'montant_desc':
        $historique = $achatModel->getHistorique("ORDER BY a.montant DESC");
        break;
    case 'montant_asc':
        $historique = $achatModel->getHistorique("ORDER BY a.montant ASC");
        break;
    default:
        $historique = $achatModel->getHistorique("ORDER BY a.date_achat DESC");
}

$topProduit = $statsService->trouverTopProduit();
$topProduits = $statsService->getTopProduits(5);
$bilan = $bilanService->getBilanMensuel(date('m'), date('Y'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi des Achats</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Suivi des Achats</h1>
        <div class="actions">
            <a href="views/ajout_achat.php" class="btn">Ajouter un Achat</a>
            <a href="views/ajout_produit.php" class="btn">Ajouter un Produit</a>
        </div>

        <h2>Statistiques</h2>
        <div class="stats-cards">
            <div class="card">
                <h3>Top Produit</h3>
                <p class="value"><?= $topProduit['nom_produit'] ?? 'N/A' ?></p>
                <p><?= $topProduit['total_achats'] ?? 0 ?> achats</p>
            </div>
            <div class="card">
                <h3>Bilan du Mois</h3>
                <p class="value"><?= $bilan['total_mensuel'] ?? 0 ?> €</p>
                <p><?= $bilan['nombre_achats'] ?? 0 ?> achats</p>
            </div>
        </div>

        <h2>Top 5 Produits</h2>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Total Achats</th>
                    <th>Montant Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($topProduits as $produit): ?>
                    <tr>
                        <td><?= $produit['nom_produit'] ?></td>
                        <td><?= $produit['total_achats'] ?></td>
                        <td><?= $produit['total_montant'] ?> €</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Historique des Achats</h2>
        <div class="filters">
            <form method="GET" class="filter-form">
                <label>Trier par :</label>
                <select name="sort">
                    <option value="date_desc">Date (récent)</option>
                    <option value="date_asc">Date (ancien)</option>
                    <option value="montant_desc">Montant (haut)</option>
                    <option value="montant_asc">Montant (bas)</option>
                </select>
                <button type="submit" class="btn-filter">Appliquer</button>
            </form>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Montant</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historique as $achat): ?>
                    <tr>
                        <td><?= $achat['nom_produit'] ?></td>
                        <td><?= $achat['montant'] ?> €</td>
                        <td><?= $achat['date_achat'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>