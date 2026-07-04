<?php
declare(strict_types=1);

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$allowedPages = [
    'home', 'about', 'news', 'contact', 'products', 'product',
    'login', 'register', 'cart', 'checkout', 'order-success',
];
$page = (string) ($_GET['page'] ?? 'home');
if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    $page = 'not-found';
}

try {
    db();
    handlePostAction();

    if (in_array($page, ['login', 'register'], true) && isLoggedIn()) {
        redirect(url('home'));
    }
    if ($page === 'checkout' && !isLoggedIn()) {
        flash('error', 'Vui lòng đăng nhập trước khi thanh toán.');
        redirect(url('login'));
    }

    require __DIR__ . '/includes/header.php';
    require __DIR__ . '/pages/' . $page . '.php';
    require __DIR__ . '/includes/footer.php';
} catch (PDOException $error) {
    http_response_code(503);
    $safeMessage = e($error->getMessage());
    require __DIR__ . '/pages/setup-error.php';
}
