<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!is_logged_in()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart.']);
    exit;
}

$input = json_decode((string) file_get_contents('php://input'), true);
$productId = (int) ($input['product_id'] ?? 0);
$quantity = max(1, (int) ($input['quantity'] ?? 1));

if ($productId <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

$stmt = db()->prepare('SELECT product_id FROM products WHERE product_id = :id LIMIT 1');
$stmt->execute(['id' => $productId]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

$cart = get_cart();
$cart[$productId] = (int) ($cart[$productId] ?? 0) + $quantity;
save_cart($cart);

echo json_encode([
    'success' => true,
    'cart_count' => cart_item_count(),
]);
