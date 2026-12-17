<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Database;
use PDO;

final class ServicesRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    public function faults(): array
    {
        return $this->pdo->query(
            "SELECT * FROM faults WHERE is_active = 1 ORDER BY category, sort_order"
        )->fetchAll();
    }

    public function symptomGuide(): array
    {
        return $this->pdo->query(
            "SELECT * FROM symptom_guide WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function howSteps(): array
    {
        return $this->pdo->query(
            "SELECT * FROM how_steps WHERE is_active = 1 ORDER BY step_no"
        )->fetchAll();
    }
}