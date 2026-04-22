<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$search = trim((string) ($_GET['search'] ?? ''));

if ($search !== '') {
    $stmt = db()->prepare('SELECT product_id, name, price, description, image FROM products WHERE name LIKE :q ORDER BY product_id DESC');
    $stmt->execute(['q' => '%' . $search . '%']);
} else {
    $stmt = db()->query('SELECT product_id, name, price, description, image FROM products ORDER BY product_id DESC');
}

$products = $stmt->fetchAll();

$pageTitle = 'Products';
require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Products</h1>
    <p class="muted">Step 3: Browse products and add items to your cart.</p>
    <form method="get" class="inline-form">
        <input type="text" name="search" placeholder="Search by product name" value="<?= h($search) ?>">
        <button type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a class="btn secondary" href="products.php">Clear</a>
        <?php endif; ?>
    </form>
</section>

<section class="grid products" style="margin-top: 16px;">
    <?php foreach ($products as $product): ?>
        <article class="card">
            <img class="product-image" src="<?= h($product['image'] ?: 'https://via.placeholder.com/420x320?text=Product') ?>" alt="<?= h($product['name']) ?>">
            <h2><?= h($product['name']) ?></h2>
            <p class="price">$<?= number_format((float) $product['price'], 2) ?></p>
            <p class="muted"><?= h(excerpt((string) $product['description'], 80)) ?></p>
            <div class="actions">
                <a class="btn secondary" href="product.php?id=<?= (int) $product['product_id'] ?>">View</a>
                <button type="button" data-add-to-cart data-product-id="<?= (int) $product['product_id'] ?>">Add to Cart</button>
            </div>
        </article>
    <?php endforeach; ?>
</section>

<?php if (!$products): ?>
    <p class="muted">No products found.</p>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php';
