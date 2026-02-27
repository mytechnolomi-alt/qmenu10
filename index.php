<?php
/**
 * QMenu — نقطه ورود
 * بدون نیاز به .htaccess کار می‌کنه
 * آدرس‌ها: index.php?url=login یا index.php?url=admin/dashboard
 */

// ═══ سرو فایل‌های استاتیک (فونت، CSS، JS، تصاویر) — قبل از Router ═══
$_ext = strtolower(pathinfo(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), PATHINFO_EXTENSION));
$_mime = [
    'css'=>'text/css','js'=>'application/javascript',
    'woff'=>'font/woff','woff2'=>'font/woff2','ttf'=>'font/ttf','eot'=>'application/vnd.ms-fontobject',
    'svg'=>'image/svg+xml','png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg',
    'gif'=>'image/gif','webp'=>'image/webp','ico'=>'image/x-icon',
];
if (isset($_mime[$_ext])) {
    $_file = __DIR__ . urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    $_real = realpath($_file);
    if ($_real && strpos($_real, realpath(__DIR__)) === 0 && is_file($_real)) {
        header('Content-Type: ' . $_mime[$_ext]);
        header('Cache-Control: public, max-age=31536000');
        readfile($_real);
        exit;
    }
}
// ═══════════════════════════════════════════════════════════════════════

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

define('BASE_PATH', __DIR__);
define('STORAGE_PATH', BASE_PATH . '/storage');

$config = require BASE_PATH . '/config/app.php';
define('APP_DEBUG', $config['debug'] ?? false);

if (APP_DEBUG) {
    ini_set('display_errors', 1);
}

session_start();

// Autoloader
spl_autoload_register(function ($class) {
    $map = [
        'Core\\'  => BASE_PATH . '/core/',
        'App\\'   => BASE_PATH . '/app/',
    ];
    foreach ($map as $prefix => $dir) {
        if (strpos($class, $prefix) === 0) {
            $relative = str_replace($prefix, '', $class);
            $file = $dir . str_replace('\\', '/', $relative) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
});

// کامپوننت‌ها
require_once BASE_PATH . '/components/db/init.php';
if (file_exists(BASE_PATH . '/components/upload/init.php')) {
    require_once BASE_PATH . '/components/upload/init.php';
}

// هسته
require_once BASE_PATH . '/core/Helpers.php';
date_default_timezone_set($config['timezone'] ?? 'Asia/Tehran');

// مسیرها و اجرا
require BASE_PATH . '/config/routes.php';
Core\Router::dispatch();