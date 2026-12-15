<?php
// موجّه التطوير المحلي: php -S localhost:8000 router.php
// يدعم الروابط النظيفة: /  /admin/login  /control  /control/login  /products ...
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $uri;
if ($uri !== '/' && is_file($file)) return false;
$routes = [
    '/' => 'index.php', '/products' => 'products.php', '/brands' => 'brands.php',
    '/cart' => 'cart.php', '/checkout' => 'checkout.php', '/track' => 'track.php',
    '/account' => 'account.php', '/wishlist' => 'wishlist.php', '/about' => 'about.php',
    '/sitemap.xml' => 'sitemap.php',
    '/admin' => 'admin/index.php', '/admin/' => 'admin/index.php',
    '/control' => 'control/index.php', '/control/' => 'control/index.php',
];
if (isset($routes[$uri])) { require __DIR__.'/'.$routes[$uri]; return true; }
if (preg_match('#^/(admin|control)/([a-z-]+)/?$#', $uri, $m)) {
    $f = __DIR__."/{$m[1]}/{$m[2]}.php";
    if (is_file($f)) { require $f; return true; }
}
if (preg_match('#^/product/([a-z0-9-]+)/?$#', $uri, $m)) { $_GET['slug']=$m[1]; require __DIR__.'/product.php'; return true; }
http_response_code(404); echo '404 — الصفحة غير موجودة';
