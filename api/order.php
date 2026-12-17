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
if (!is_array($data) || empty($data['items'])) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Empty order']);
    exit;
}

$name  = trim((string)($data['name']  ?? 'WhatsApp Customer'));
$phone = trim((string)($data['phone'] ?? 'not-provided'));
$items = $data['items'];

$pdo = Database::pdo();

try {
    $pdo->beginTransaction();

    // Calculate total from DB prices (never trust prices sent from browser)
    $total = 0.0;
    $resolved = [];

    $priceStmt = $pdo->prepare("SELECT id, name, price FROM products WHERE id = :id AND is_active = 1");

    foreach ($items as $it) {
        $id  = (int)($it['id'] ?? 0);
        $qty = max(1, (int)($it['qty'] ?? 1));

        $priceStmt->execute([':id' => $id]);
        $prod = $priceStmt->fetch();
        if (!$prod) {
            throw new RuntimeException("Product not found: {$id}");
        }

        $lineTotal = (float)$prod['price'] * $qty;
        $total += $lineTotal;
        $resolved[] = [
            'product_id' => (int)$prod['id'],
            'qty'        => $qty,
            'price'      => (float)$prod['price'],
        ];
    }

    // Create order
    $orderStmt = $pdo->prepare(
        "INSERT INTO orders (name, phone, total, status)
         VALUES (:name, :phone, :total, 'new')"
    );
    $orderStmt->execute([
        ':name'  => $name,
        ':phone' => $phone,
        ':total' => $total,
    ]);
    $orderId = (int)$pdo->lastInsertId();

    // Insert order items
    $itemStmt = $pdo->prepare(
        "INSERT INTO order_items (order_id, product_id, qty, price)
         VALUES (:order_id, :product_id, :qty, :price)"
    );
    foreach ($resolved as $r) {
        $itemStmt->execute([
            ':order_id'   => $orderId,
            ':product_id' => $r['product_id'],
            ':qty'        => $r['qty'],
            ':price'      => $r['price'],
        ]);
    }

    $pdo->commit();

    echo json_encode(['ok' => true, 'order_id' => $orderId, 'total' => $total]);
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => $ex->getMessage()]);
}