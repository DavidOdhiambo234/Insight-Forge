<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Database;
use PDO;

final class CoursesRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    public function courses(): array
    {
        return $this->pdo->query(
            "SELECT * FROM courses WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function courseRates(): array
    {
        return $this->pdo->query(
            "SELECT * FROM course_rates WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }
}