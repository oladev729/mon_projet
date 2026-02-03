<?php
class StatsService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function trouverTopProduit() {
        $sql = "SELECT p.nom_produit, COUNT(a.id_achat) AS total_achats, SUM(a.montant) AS total_montant
                FROM achats a
                JOIN produits p ON a.id_produit = p.id_produit
                GROUP BY a.id_produit
                ORDER BY total_achats DESC
                LIMIT 1";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTopProduits($limit = 5) {
        $sql = "SELECT p.nom_produit, COUNT(a.id_achat) AS total_achats, SUM(a.montant) AS total_montant
                FROM achats a
                JOIN produits p ON a.id_produit = p.id_produit
                GROUP BY a.id_produit
                ORDER BY total_achats DESC
                LIMIT :limit";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>