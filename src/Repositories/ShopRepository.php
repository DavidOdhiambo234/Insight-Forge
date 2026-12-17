<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ShopRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    public function allProducts(): array
    {
        return $this->pdo->query(
            "SELECT * FROM products WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }
}