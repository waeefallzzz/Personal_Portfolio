<?php
// Local dev router that mimics vercel.json routing.
// Run from the project folder:  php -S localhost:8000 -t public dev-router.php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Real files in public/ (css, js, images) are served as-is
if ($path !== '/' && is_file(__DIR__ . '/public' . $path)) {
    return false;
}

if ($path === '/') {
    require __DIR__ . '/api/index.php';
} elseif (preg_match('#^/(index|profile|portfolio|contact)(?:\.php)?/?$#', $path, $m)) {
    require __DIR__ . '/api/' . $m[1] . '.php';
} else {
    http_response_code(404);
    echo '404 Not Found';
}
