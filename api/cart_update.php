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
    echo json_encode(['success' => false, 'message' => 'Please login to update cart.']);
    exit;
}

$input = json_decode((string) file_get_contents('php://input'), true);
$productId = (int) ($input['product_id'] ?? 0);
$quantity = (int) ($input['quantity'] ?? 0);

if ($productId <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

$cart = get_cart();
if (!isset($cart[$productId])) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Product is not in cart']);
    exit;
}

if ($quantity <= 0) {
    unset($cart[$productId]);
} else {
    $cart[$productId] = $quantity;
}

save_cart($cart);

$items = get_cart_products();
$total = cart_total_amount($items);

echo json_encode([
    'success' => true,
    'cart_count' => cart_item_count(),
    'total' => number_format($total, 2, '.', ''),
]);
