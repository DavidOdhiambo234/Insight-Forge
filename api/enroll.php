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

$name           = trim((string)($data['name']           ?? ''));
$email          = trim((string)($data['email']          ?? ''));
$phone          = trim((string)($data['phone']          ?? ''));
$town           = trim((string)($data['town']           ?? ''));
$courseLabel    = trim((string)($data['course']         ?? ''));
$modeRaw        = trim((string)($data['mode']           ?? ''));
$preferredStart = trim((string)($data['start']          ?? ''));
$level          = trim((string)($data['level']          ?? ''));
$hasDevice      = trim((string)($data['device']         ?? ''));
$why            = trim((string)($data['why']            ?? ''));
$hearAboutUs    = trim((string)($data['hear']           ?? ''));

if ($name === '' || $email === '' || $phone === '' || $courseLabel === '' || $modeRaw === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

$mode = (stripos($modeRaw, 'online') !== false) ? 'online' : 'physical';

$pdo = Database::pdo();

// Try to match course_id from courses table
$courseId = null;
$cStmt = $pdo->prepare("SELECT id FROM courses WHERE title = :title AND is_active = 1 LIMIT 1");
$cStmt->execute([':title' => $courseLabel]);
$found = $cStmt->fetch();
if ($found) {
    $courseId = (int)$found['id'];
}

$stmt = $pdo->prepare(
    "INSERT INTO enrollments
        (name, email, phone, town, course_id, course_label, mode, preferred_start, level, has_device, why, hear_about_us)
     VALUES
        (:name, :email, :phone, :town, :course_id, :course_label, :mode, :preferred_start, :level, :has_device, :why, :hear_about_us)"
);

$stmt->execute([
    ':name'            => $name,
    ':email'           => $email,
    ':phone'           => $phone,
    ':town'            => $town,
    ':course_id'       => $courseId,
    ':course_label'    => $courseLabel,
    ':mode'            => $mode,
    ':preferred_start' => $preferredStart,
    ':level'           => $level,
    ':has_device'      => $hasDevice,
    ':why'             => $why !== '' ? $why : null,
    ':hear_about_us'   => $hearAboutUs,
]);

echo json_encode(['ok' => true, 'id' => $pdo->lastInsertId()]);