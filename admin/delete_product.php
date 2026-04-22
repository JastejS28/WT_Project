<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admin/dashboard.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);
if ($productId <= 0) {
    $_SESSION['flash_error'] = 'Invalid product.';
    redirect('admin/dashboard.php');
}

$stmt = db()->prepare('DELETE FROM products WHERE product_id = :id');
$stmt->execute(['id' => $productId]);

$_SESSION['flash_success'] = 'Product deleted.';
redirect('admin/dashboard.php');
