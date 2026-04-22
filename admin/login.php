<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

if (is_admin_logged_in()) {
    redirect('admin/dashboard.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email !== ADMIN_EMAIL || $password !== ADMIN_PASSWORD) {
        $errors[] = 'Invalid admin credentials.';
    }

    if (!$errors) {
        $_SESSION['is_admin'] = true;
        $_SESSION['flash_success'] = 'Admin login successful.';
        redirect('admin/dashboard.php');
    }
}

$pageTitle = 'Admin Login';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="card form-card">
    <h1>Admin Login</h1>
    <p class="muted">Default credentials: <?= h(ADMIN_EMAIL) ?> / <?= h(ADMIN_PASSWORD) ?></p>

    <?php if ($errors): ?>
        <div class="alert error">
            <?php foreach ($errors as $error): ?>
                <div><?= h($error) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required value="<?= h($email) ?>">

        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>

        <button type="submit">Login as Admin</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php';
