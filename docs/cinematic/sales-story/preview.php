<?php

// Local, read-only homepage study. Run with:
// php -S 127.0.0.1:8035 -t public docs/cinematic/sales-story/preview.php
if (PHP_SAPI !== 'cli-server' || ($_SERVER['REMOTE_ADDR'] ?? '') !== '127.0.0.1') {
    http_response_code(404);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (in_array($path, ['/assets/sales-story.css', '/assets/sales-story.js'], true)) {
    header('Content-Type: '.(str_ends_with($path, '.css') ? 'text/css; charset=utf-8' : 'text/javascript; charset=utf-8'));
    header('Cache-Control: no-store');
    readfile(__DIR__.'/'.basename($path));
    exit;
}

if (str_starts_with($path, '/assets/')) {
    return false;
}

if (! in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit('Read-only visual preview.');
}

chdir(dirname(__DIR__, 3));
ini_set('display_errors', '0');
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->booted(function () use ($app) {
    $app['view']->getFinder()->prependLocation(__DIR__.'/views');
});

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::capture();
$response = $kernel->handle($request);
$response->headers->set('X-Robots-Tag', 'noindex, nofollow');
$response->headers->set('Cache-Control', 'no-store');
$response->send();
$kernel->terminate($request, $response);
