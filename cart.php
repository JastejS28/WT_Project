<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$items = get_cart_products();
$total = cart_total_amount($items);

$pageTitle = 'Cart';
require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Your Cart</h1>
    <p class="muted">Step 4: Review items, update quantity, then continue to checkout.</p>

    <?php if (!$items): ?>
        <p class="muted">Your cart is empty.</p>
        <a class="btn" href="products.php">Browse Products</a>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= h($item['name']) ?></td>
                            <td>$<?= number_format((float) $item['price'], 2) ?></td>
                            <td>
                                <input type="number" min="1" value="<?= (int) $item['quantity'] ?>" data-cart-qty="<?= (int) $item['product_id'] ?>">
                            </td>
                            <td>$<?= number_format((float) $item['subtotal'], 2) ?></td>
                            <td>
                                <button type="button" class="danger" data-cart-remove="<?= (int) $item['product_id'] ?>">Remove</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <h3 id="cart-total">Total: $<?= number_format($total, 2) ?></h3>
        <div class="actions">
            <a class="btn" href="checkout.php">Proceed to Checkout</a>
            <a class="btn secondary" href="products.php">Continue Shopping</a>
        </div>
    <?php endif; ?>
</section>

<script>
(async () => {
    async function updateCart(productId, quantity) {
        const response = await fetch('api/cart_update.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId, quantity: quantity })
        });

        const data = await response.json();
        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Cart update failed.');
        }

        return data;
    }

    document.querySelectorAll('[data-cart-qty]').forEach((input) => {
        input.addEventListener('change', async () => {
            const productId = Number(input.getAttribute('data-cart-qty'));
            const qty = Number(input.value);
            if (!productId || qty < 1) {
                return;
            }

            try {
                await updateCart(productId, qty);
                window.location.reload();
            } catch (error) {
                alert(error.message || 'Could not update quantity.');
            }
        });
    });

    document.querySelectorAll('[data-cart-remove]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const productId = Number(btn.getAttribute('data-cart-remove'));
            if (!productId) {
                return;
            }

            try {
                await updateCart(productId, 0);
                window.location.reload();
            } catch (error) {
                alert(error.message || 'Could not remove item.');
            }
        });
    });
})();
</script>
<?php require_once __DIR__ . '/includes/footer.php';
