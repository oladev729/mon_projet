<?php
class Produit {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function ajouterProduit($nomProduit) {
        $sql = "INSERT INTO produits (nom_produit) VALUES (:nom)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['nom' => $nomProduit]);
        return $this->pdo->lastInsertId();
    }

    public function getProduits() {
        $sql = "SELECT * FROM produits";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>