<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

unset($_SESSION['is_admin']);
$_SESSION['flash_success'] = 'Admin logged out.';
redirect('admin/login.php');
