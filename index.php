<?php
require_once __DIR__ . '/security.php';
require_once __DIR__ . '/optimizasyon.php';
if (is_file(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}
require_once __DIR__ . '/config/products.php';
require_once __DIR__ . '/config/contact.php';
require_once __DIR__ . '/includes/helpers.php';
$products = load_products($products);
if (($_GET['api'] ?? '') === 'usd_try_rate') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        header('Allow: GET');
        exit;
    }

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    $usdTryRate = current_usd_try_rate();
    if ($usdTryRate === null) {
        http_response_code(503);
        echo json_encode(['error' => 'usd_rate_unavailable']);
        exit;
    }

    echo json_encode([
        'rate' => $usdTryRate['rate'],
        'updated_at' => $usdTryRate['updated_at'],
    ]);
    exit;
}
require_once __DIR__ . '/includes/actions.php';
$usdTryRate = in_array($page ?? ($_GET['page'] ?? 'home'), ['home', 'product', 'cart'], true)
    ? current_usd_try_rate()
    : null;
?>
<?php require __DIR__ . '/includes/layout/header.php'; ?>
<?php require __DIR__ . '/includes/layout/alerts.php'; ?>
<?php
$pageFiles = [
    'home' => 'home.php',
    'product' => 'product.php',
    'login' => 'login.php',
    'register' => 'register.php',
    'cart' => 'cart.php',
    'success' => 'success.php',
    'admin' => 'admin.php',
    'profile' => 'profile.php',
    'orders' => 'orders.php',
    'tools' => 'tools.php',
    'support' => 'support.php',
];
require __DIR__ . '/pages/' . $pageFiles[$page];
?>
<?php require __DIR__ . '/includes/layout/footer.php'; ?>
<?php require __DIR__ . '/includes/layout/support.php'; ?>
<script src="assets/js/app.js?v=20261207-7" defer></script>
</body>
</html>