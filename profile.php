<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
require_login();

$user = current_user();
if (!$user) {
    $_SESSION['flash_error'] = 'Session expired. Please login again.';
    redirect('login.php');
}

$pageTitle = 'Profile';
require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>User Profile</h1>
    <p><strong>Name:</strong> <?= h($user['name']) ?></p>
    <p><strong>Email:</strong> <?= h($user['email']) ?></p>
    <div class="actions">
        <a class="btn" href="orders.php">View Order History</a>
        <a class="btn secondary" href="products.php">Continue Shopping</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php';
