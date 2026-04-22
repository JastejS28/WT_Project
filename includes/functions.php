<?php

declare(strict_types=1);

require_once __DIR__ . '/db.php';

function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function excerpt(string $text, int $max = 90): string
{
    $plain = trim($text);
    if (strlen($plain) <= $max) {
        return $plain;
    }

    return rtrim(substr($plain, 0, $max)) . '...';
}

function redirect(string $path): void
{
    header('Location: ' . site_url($path));
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Please login to continue.';
        redirect('login.php');
    }
}

function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    $stmt = db()->prepare('SELECT user_id, name, email FROM users WHERE user_id = :id LIMIT 1');
    $stmt->execute(['id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['is_admin']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        $_SESSION['flash_error'] = 'Admin login required.';
        redirect('admin/login.php');
    }
}

function flash(string $key): ?string
{
    if (!isset($_SESSION[$key])) {
        return null;
    }

    $value = (string) $_SESSION[$key];
    unset($_SESSION[$key]);

    return $value;
}

function get_cart(): array
{
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    return $_SESSION['cart'];
}

function save_cart(array $cart): void
{
    $_SESSION['cart'] = $cart;
}

function cart_item_count(): int
{
    $cart = get_cart();
    $count = 0;

    foreach ($cart as $qty) {
        $count += (int) $qty;
    }

    return $count;
}

function get_cart_products(): array
{
    $cart = get_cart();

    if (empty($cart)) {
        return [];
    }

    $ids = array_map('intval', array_keys($cart));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = db()->prepare("SELECT product_id, name, price, image FROM products WHERE product_id IN ($placeholders)");
    $stmt->execute($ids);

    $rows = $stmt->fetchAll();
    $items = [];

    foreach ($rows as $row) {
        $pid = (int) $row['product_id'];
        $qty = (int) ($cart[$pid] ?? 0);
        if ($qty <= 0) {
            continue;
        }
        $price = (float) $row['price'];
        $subtotal = $price * $qty;
        $items[] = [
            'product_id' => $pid,
            'name' => $row['name'],
            'price' => $price,
            'image' => $row['image'],
            'quantity' => $qty,
            'subtotal' => $subtotal,
        ];
    }

    return $items;
}

function cart_total_amount(array $items): float
{
    $total = 0.0;
    foreach ($items as $item) {
        $total += (float) $item['subtotal'];
    }

    return $total;
}
