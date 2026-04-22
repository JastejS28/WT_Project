<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'WT Shop';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chivo:wght@400;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h(site_url('assets/css/style.css')) ?>">
</head>
<body>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="<?= h(site_url('index.php')) ?>">WT Shop</a>
            <nav class="nav-links">
                <a href="<?= h(site_url('index.php')) ?>">Home</a>
                <?php if ($user): ?>
                    <a href="<?= h(site_url('products.php')) ?>">Products</a>
                    <a href="<?= h(site_url('cart.php')) ?>">Cart (<?= cart_item_count() ?>)</a>
                    <a href="<?= h(site_url('checkout.php')) ?>">Checkout</a>
                    <a href="<?= h(site_url('orders.php')) ?>">Orders</a>
                    <a href="<?= h(site_url('profile.php')) ?>">Profile</a>
                    <a href="<?= h(site_url('logout.php')) ?>">Logout</a>
                <?php else: ?>
                    <a href="<?= h(site_url('login.php')) ?>">Login</a>
                    <a href="<?= h(site_url('register.php')) ?>">Register</a>
                <?php endif; ?>
                <a href="<?= h(site_url('admin/login.php')) ?>">Admin</a>
            </nav>
        </div>
    </header>
    <main class="container main-content">
        <?php if ($message = flash('flash_success')): ?>
            <div class="alert success"><?= h($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash('flash_error')): ?>
            <div class="alert error"><?= h($message) ?></div>
        <?php endif; ?>
