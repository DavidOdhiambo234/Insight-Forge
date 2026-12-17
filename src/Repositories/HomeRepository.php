<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Database;
use PDO;

/**
 * All the reads the home page needs, in one place.
 * Every query is prepared and filtered to active rows only.
 */
final class HomeRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    private function active(string $table, string $orderBy = 'sort_order'): array
    {
        return $this->pdo->query(
            "SELECT * FROM {$table} WHERE is_active = 1 ORDER BY {$orderBy}"
        )->fetchAll();
    }

    public function trustItems(): array { return $this->active('trust_items'); }
    public function services(): array   { return $this->active('services'); }
    public function whyPoints(): array  { return $this->active('why_points'); }
    public function faqs(): array       { return $this->active('faqs'); }

    public function howSteps(): array
    {
        return $this->pdo->query(
            "SELECT * FROM how_steps WHERE is_active = 1 ORDER BY step_no"
        )->fetchAll();
    }

    public function homeProducts(int $limit = 4): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM products
             WHERE is_active = 1 AND show_on_home = 1
             ORDER BY sort_order
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function homeTeam(): array
    {
        return $this->pdo->query(
            "SELECT * FROM team_members
             WHERE is_active = 1 AND show_on_home = 1
             ORDER BY sort_order"
        )->fetchAll();
    }
}