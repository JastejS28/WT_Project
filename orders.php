<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$stmt = db()->prepare('SELECT order_id, total_amount, address, phone, created_at FROM orders WHERE user_id = :user_id ORDER BY order_id DESC');
$stmt->execute(['user_id' => (int) $_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$orderItems = [];
if ($orders) {
    $orderIds = array_map(static fn ($row) => (int) $row['order_id'], $orders);
    $placeholders = implode(',', array_fill(0, count($orderIds), '?'));

    $itemStmt = db()->prepare("SELECT oi.order_id, oi.quantity, p.name FROM order_items oi JOIN products p ON p.product_id = oi.product_id WHERE oi.order_id IN ($placeholders)");
    $itemStmt->execute($orderIds);

    foreach ($itemStmt->fetchAll() as $item) {
        $oid = (int) $item['order_id'];
        $orderItems[$oid][] = $item['name'] . ' x ' . $item['quantity'];
    }
}

$pageTitle = 'Order History';
require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Order History</h1>

    <?php if (!$orders): ?>
        <p class="muted">You have no orders yet.</p>
        <a class="btn" href="products.php">Shop Now</a>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Products</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <?php $oid = (int) $order['order_id']; ?>
                    <tr>
                        <td>#<?= $oid ?></td>
                        <td><?= h(implode(', ', $orderItems[$oid] ?? [])) ?></td>
                        <td>$<?= number_format((float) $order['total_amount'], 2) ?></td>
                        <td>Placed</td>
                        <td><?= h((string) $order['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php';
