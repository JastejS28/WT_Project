<?php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const DB_HOST = 'localhost';
const DB_NAME = 'wt_shop';
const DB_USER = 'root';
const DB_PASS = '';

const APP_BASE_PATH = '/wt_project/';

const ADMIN_EMAIL = 'admin@shop.local';
const ADMIN_PASSWORD = 'admin123';

function site_url(string $path = ''): string
{
    $base = rtrim(APP_BASE_PATH, '/');
    $cleanPath = ltrim($path, '/');

    if ($cleanPath === '') {
        return $base . '/';
    }

    return $base . '/' . $cleanPath;
}
