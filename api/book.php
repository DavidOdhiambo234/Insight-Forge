<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Core/Database.php';

use App\Core\Database;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON']);
    exit;
}

$name    = trim((string)($data['name']    ?? ''));
$phone   = trim((string)($data['phone']   ?? ''));
$service = trim((string)($data['service'] ?? ''));
$message = trim((string)($data['message'] ?? ''));

if ($name === '' || $phone === '' || $service === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

$stmt = Database::pdo()->prepare(
    "INSERT INTO bookings (name, phone, service, message)
     VALUES (:name, :phone, :service, :message)"
);
$stmt->execute([
    ':name'    => $name,
    ':phone'   => $phone,
    ':service' => $service,
    ':message' => $message !== '' ? $message : null,
]);

echo json_encode(['ok' => true, 'id' => Database::pdo()->lastInsertId()]);