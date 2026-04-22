<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$items = get_cart_products();
if (!$items) {
    $_SESSION['flash_error'] = 'Your cart is empty.';
    redirect('cart.php');
}

$total = cart_total_amount($items);
$errors = [];
$address = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim((string) ($_POST['address'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));

    if (strlen($address) < 10) {
        $errors[] = 'Address must be at least 10 characters.';
    }

    if (!preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) {
        $errors[] = 'Phone number must be 7-15 characters and can include +, -, and spaces.';
    }

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, address, phone) VALUES (:user_id, :total_amount, :address, :phone)');
            $stmt->execute([
                'user_id' => (int) $_SESSION['user_id'],
                'total_amount' => $total,
                'address' => $address,
                'phone' => $phone,
            ]);

            $orderId = (int) $pdo->lastInsertId();

            $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity) VALUES (:order_id, :product_id, :quantity)');

            foreach ($items as $item) {
                $itemStmt->execute([
                    'order_id' => $orderId,
                    'product_id' => (int) $item['product_id'],
                    'quantity' => (int) $item['quantity'],
                ]);
            }

            save_cart([]);
            $pdo->commit();

            $_SESSION['flash_success'] = 'Order placed successfully. Your order ID is #' . $orderId;
            redirect('orders.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = 'Could not place order. Please try again.';
        }
    }
}

$pageTitle = 'Checkout';
require_once __DIR__ . '/includes/header.php';
?>
<section class="card" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;">
    <div>
        <h1>Checkout</h1>
        <p class="muted">Step 5: Enter delivery details and place your order.</p>
        <?php if ($errors): ?>
            <div class="alert error">
                <?php foreach ($errors as $error): ?>
                    <div><?= h($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <label for="address">Shipping Address</label>
            <textarea id="address" name="address" required><?= h($address) ?></textarea>

            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" required value="<?= h($phone) ?>">

            <button type="submit">Place Order</button>
        </form>
    </div>

    <div class="card">
        <h2>Order Summary</h2>
        <?php foreach ($items as $item): ?>
            <p><?= h($item['name']) ?> x <?= (int) $item['quantity'] ?>
                <span class="price" style="float:right;">$<?= number_format((float) $item['subtotal'], 2) ?></span>
            </p>
        <?php endforeach; ?>
        <hr>
        <h3>Total: $<?= number_format($total, 2) ?></h3>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php';
