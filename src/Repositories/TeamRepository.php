<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Database;
use PDO;

final class TeamRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    /** All active team members (for team.php) */
    public function all(): array
    {
        return $this->pdo->query(
            "SELECT * FROM team_members WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }
}