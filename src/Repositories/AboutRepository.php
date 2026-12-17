<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Core\Database;
use PDO;

final class AboutRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::pdo();
    }

    public function labPhotos(): array
    {
        return $this->pdo->query(
            "SELECT * FROM lab_photos WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function labTools(): array
    {
        return $this->pdo->query(
            "SELECT * FROM lab_tools WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function trainingModes(): array
    {
        return $this->pdo->query(
            "SELECT * FROM training_modes WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function courseRates(): array
    {
        return $this->pdo->query(
            "SELECT * FROM course_rates WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function compliancePoints(): array
    {
        return $this->pdo->query(
            "SELECT * FROM compliance_points WHERE is_active = 1 ORDER BY sort_order"
        )->fetchAll();
    }

    public function clientCareSteps(): array
    {
        return $this->pdo->query(
            "SELECT * FROM client_care_steps WHERE is_active = 1 ORDER BY step_no"
        )->fetchAll();
    }
}