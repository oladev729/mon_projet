<?php
class Achat {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function ajouterAchat($idProduit, $montant, $dateAchat) {
        $sql = "INSERT INTO achats (id_produit, montant, date_achat) VALUES (:id_produit, :montant, :date_achat)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id_produit' => $idProduit,
            'montant' => $montant,
            'date_achat' => $dateAchat
        ]);
        return $this->pdo->lastInsertId();
    }

    public function getHistorique() {
        $sql = "SELECT a.*, p.nom_produit FROM achats a JOIN produits p ON a.id_produit = p.id_produit ORDER BY a.date_achat DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>