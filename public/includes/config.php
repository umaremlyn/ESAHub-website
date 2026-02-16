<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_NAME', 'esahub_africa');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_NAME', 'ESAHub Africa');
define('BASE_URL', '');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_WEB_PATH', '/assets/uploads/');
define('WHATSAPP_NUMBER', '2347013596333');
