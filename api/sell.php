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

$name            = trim((string)($data['name']            ?? ''));
$phone           = trim((string)($data['phone']           ?? ''));
$email           = trim((string)($data['email']           ?? ''));
$deviceType      = trim((string)($data['deviceType']      ?? ''));
$model           = trim((string)($data['model']           ?? ''));
$serial          = trim((string)($data['serial']          ?? ''));
$yearBought      = trim((string)($data['yearBought']      ?? ''));
$conditionLabel  = trim((string)($data['condition']       ?? ''));
$faultDesc       = trim((string)($data['faultDescription']?? ''));
$lockStatus      = trim((string)($data['lockStatus']      ?? ''));
$accessories     = trim((string)($data['accessories']     ?? ''));
$askingPrice     = trim((string)($data['askingPrice']     ?? ''));
$handover        = trim((string)($data['handover']        ?? ''));
$proofType       = trim((string)($data['proofType']       ?? ''));
$payoutPhone     = trim((string)($data['payoutPhone']     ?? ''));

if ($name === '' || $phone === '' || $email === '' || $deviceType === '' || $model === '' || $serial === '' || $conditionLabel === '' || $faultDesc === '' || $lockStatus === '' || $handover === '' || $proofType === '' || $payoutPhone === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Missing required fields']);
    exit;
}

$stmt = Database::pdo()->prepare(
    "INSERT INTO device_submissions
        (name, phone, email, device_type, model, serial, year_bought, condition_label, fault_desc, lock_status, accessories, asking_price, handover, proof_type, payout_phone)
     VALUES
        (:name, :phone, :email, :device_type, :model, :serial, :year_bought, :condition_label, :fault_desc, :lock_status, :accessories, :asking_price, :handover, :proof_type, :payout_phone)"
);

$stmt->execute([
    ':name'            => $name,
    ':phone'           => $phone,
    ':email'           => $email,
    ':device_type'     => $deviceType,
    ':model'           => $model,
    ':serial'          => $serial,
    ':year_bought'     => $yearBought,
    ':condition_label' => $conditionLabel,
    ':fault_desc'      => $faultDesc,
    ':lock_status'     => $lockStatus,
    ':accessories'     => $accessories,
    ':asking_price'    => $askingPrice,
    ':handover'        => $handover,
    ':proof_type'      => $proofType,
    ':payout_phone'    => $payoutPhone,
]);

echo json_encode(['ok' => true, 'id' => Database::pdo()->lastInsertId()]);