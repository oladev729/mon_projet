<?php
class BilanService {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getBilanMensuel($mois, $annee) {
        $sql = "SELECT 
                    SUM(montant) AS total_mensuel,
                    COUNT(id_achat) AS nombre_achats
                FROM achats
                WHERE MONTH(date_achat) = :mois AND YEAR(date_achat) = :annee";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['mois' => $mois, 'annee' => $annee]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>