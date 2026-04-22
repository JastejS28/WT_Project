<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$productId = (int) ($_GET['id'] ?? 0);
if ($productId <= 0) {
    $_SESSION['flash_error'] = 'Product not found.';
    redirect('products.php');
}

$stmt = db()->prepare('SELECT product_id, name, price, description, image FROM products WHERE product_id = :id LIMIT 1');
$stmt->execute(['id' => $productId]);
$product = $stmt->fetch();

if (!$product) {
    $_SESSION['flash_error'] = 'Product not found.';
    redirect('products.php');
}

$pageTitle = 'Product Details';
require_once __DIR__ . '/includes/header.php';
?>
<section class="card" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;">
    <img class="product-image" src="<?= h($product['image'] ?: 'https://via.placeholder.com/600x420?text=Product') ?>" alt="<?= h($product['name']) ?>">
    <div>
        <h1><?= h($product['name']) ?></h1>
        <p class="price">$<?= number_format((float) $product['price'], 2) ?></p>
        <p><?= nl2br(h((string) $product['description'])) ?></p>
        <div class="actions">
            <button type="button" data-add-to-cart data-product-id="<?= (int) $product['product_id'] ?>">Add to Cart</button>
            <a class="btn secondary" href="products.php">Back to Products</a>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php';
