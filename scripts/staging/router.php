<?php
/**
 * Development router for PHP's built-in web server.
 *
 * Apache users never hit this file; it emulates the rewrite rules in .htaccess
 * so the app can run locally with:
 *
 *   php -S 127.0.0.1:8088 -t <app-root> scripts/staging/router.php
 *
 * (module names are case-insensitive, matching the [NC] flag in .htaccess)
 */

$root = dirname(__DIR__, 2);
$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve real files (css, js, images, php endpoints such as form_action.php) directly.
if ($uri !== '/' && is_file($root . $uri)) {
    return false;
}

// /login/<error>  ->  login.php?error=<error>
if (preg_match('#^/login/([a-zA-Z0-9_-]+)/?$#', $uri, $m)) {
    $_GET['error'] = $m[1];
    require $root . '/login.php';
    return true;
}

// /home/Welcome, /notification/X, /activity/X  ->  one segment modules
if (preg_match('#^/(home|notification|activity)/([a-zA-Z0-9_-]+)/?$#i', $uri, $m)) {
    $file = strcasecmp($m[1], 'home') === 0 ? 'home.php' : (strcasecmp($m[1], 'notification') === 0 ? 'notification.php' : 'activity.php');
    $_GET['page_identity'] = $m[2];
    $_GET['related_id'] = '';
    if (is_file($root . '/' . $file)) { require $root . '/' . $file; return true; }
}

// /<module>/<page>/<related_id>  ->  <module>.php?page_identity=..&related_id=..
$modules = array(
    'home' => 'home.php', 'setup' => 'setup.php', 'sales' => 'sales.php', 'purchase' => 'purchase.php',
    'inventory' => 'inventory.php', 'report' => 'report.php', 'account' => 'account.php', 'hrm' => 'hrm.php',
    'production' => 'production.php', 'requisition' => 'requisition.php', 'recipe' => 'Recipe.php',
    'notification' => 'notification.php', 'activity' => 'activity.php',
);
if (preg_match('#^/([a-zA-Z0-9_-]+)/([a-zA-Z0-9_-]+)/([a-zA-Z0-9_-]+)/?$#', $uri, $m)) {
    foreach ($modules as $key => $file) {
        if (strcasecmp($m[1], $key) === 0 && is_file($root . '/' . $file)) {
            $_GET['page_identity'] = $m[2];
            $_GET['related_id'] = $m[3];
            require $root . '/' . $file;
            return true;
        }
    }
}

if ($uri === '/' || $uri === '/index.php') {
    require $root . '/index.php';
    return true;
}

http_response_code(404);
echo 'Not found: ' . htmlspecialchars($uri);
