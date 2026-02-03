<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../backend/services/StatsService.php';
require_once __DIR__ . '/../backend/config/db.php';

class StatsServiceTest extends TestCase {
    private $pdo;

    protected function setUp(): void {
        $this->pdo = new PDO("mysql:host=localhost;dbname=mon_projet", 'root', '');
    }

    public function testTrouverTopProduit() {
        $statsService = new StatsService($this->pdo);
        $topProduit = $statsService->trouverTopProduit();
        $this->assertIsArray($topProduit);
    }
}
?>