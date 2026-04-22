<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$pageTitle = 'Home';
$stmt = db()->query('SELECT product_id, name, price, description, image FROM products ORDER BY product_id DESC LIMIT 6');
$featured = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Home -> Login -> Products -> Cart -> Checkout</h1>
    <p>A guided shopping flow for your project demo: start on Home, sign in, browse products, add items to cart, and place your order.</p>
    <div class="actions">
        <?php if (is_logged_in()): ?>
            <a class="btn" href="products.php">Continue to Products</a>
            <a class="btn secondary" href="cart.php">Go to Cart</a>
        <?php else: ?>
            <a class="btn" href="login.php">Start with Login</a>
            <a class="btn secondary" href="register.php">Create Account</a>
        <?php endif; ?>
    </div>
</section>

<section>
    <h2>Featured Products</h2>
    <div class="grid products">
        <?php foreach ($featured as $product): ?>
            <article class="card">
                <img class="product-image" src="<?= h($product['image'] ?: 'https://via.placeholder.com/420x320?text=Product') ?>" alt="<?= h($product['name']) ?>">
                <h3><?= h($product['name']) ?></h3>
                <p class="price">$<?= number_format((float) $product['price'], 2) ?></p>
                <p class="muted"><?= h(excerpt((string) $product['description'], 90)) ?></p>
                <a class="btn" href="product.php?id=<?= (int) $product['product_id'] ?>">View Details</a>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$featured): ?>
        <p class="muted">No products yet. Admin can add products from the dashboard.</p>
    <?php endif; ?>
</section>

<section class="card" style="margin-top: 20px;">
    <h2>Project Submission Details</h2>
    <p>Created by - jastej singh 08014812723</p>
    <p>aditya channa- 06714812723</p>
    <p>dhruv anand 07514812723</p>
    <p><strong>class- 6CSTAIML4C</strong></p>
    <p><strong>Submitted to Narinder Kaur Maam</strong></p>
</section>
<?php require_once __DIR__ . '/includes/footer.php';
