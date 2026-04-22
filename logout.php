<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

unset($_SESSION['user_id']);
$_SESSION['flash_success'] = 'You have been logged out.';
redirect('index.php');
