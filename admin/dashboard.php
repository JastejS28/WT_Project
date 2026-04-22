<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_admin();

$products = db()->query('SELECT product_id, name, price, image FROM products ORDER BY product_id DESC')->fetchAll();
$orders = db()->query('SELECT order_id, user_id, total_amount, address, phone, created_at FROM orders ORDER BY order_id DESC')->fetchAll();

$pageTitle = 'Admin Dashboard';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <h1>Admin Dashboard</h1>
    <div class="actions">
        <a class="btn" href="add_product.php">Add Product</a>
        <a class="btn secondary" href="logout.php">Admin Logout</a>
    </div>
</section>

<section class="card" style="margin-top: 16px;">
    <h2>Products</h2>
    <?php if (!$products): ?>
        <p class="muted">No products available.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Image</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int) $product['product_id'] ?></td>
                            <td><?= h($product['name']) ?></td>
                            <td>$<?= number_format((float) $product['price'], 2) ?></td>
                            <td>
                                <?php if ((string) $product['image'] !== ''): ?>
                                    <img src="<?= h((string) $product['image']) ?>" alt="<?= h($product['name']) ?>" style="width:56px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #d4cbc0;display:block;margin-bottom:6px;">
                                <?php endif; ?>
                                <span class="muted"><?= h((string) $product['image']) ?></span>
                            </td>
                            <td>
                                <form method="post" action="delete_product.php" onsubmit="return confirm('Delete this product?');">
                                    <input type="hidden" name="product_id" value="<?= (int) $product['product_id'] ?>">
                                    <button type="submit" class="danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="card" style="margin-top: 16px;">
    <h2>Orders</h2>
    <?php if (!$orders): ?>
        <p class="muted">No orders placed yet.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>User ID</th>
                        <th>Total</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= (int) $order['order_id'] ?></td>
                            <td><?= (int) $order['user_id'] ?></td>
                            <td>$<?= number_format((float) $order['total_amount'], 2) ?></td>
                            <td><?= h((string) $order['address']) ?></td>
                            <td><?= h((string) $order['phone']) ?></td>
                            <td>Placed</td>
                            <td><?= h((string) $order['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php';
