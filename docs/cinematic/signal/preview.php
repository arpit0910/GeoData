<?php
// php -S 127.0.0.1:8034 -t public docs/cinematic/signal/preview.php
if (PHP_SAPI !== 'cli-server' || $_SERVER['REMOTE_ADDR'] !== '127.0.0.1') exit;
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (in_array($path, ['/assets/cinema.js', '/assets/cinema.css', '/assets/api-motion.js', '/assets/api-motion.css', '/assets/jaipur-photo.jpg'], true)) {
    header('Content-Type: '.(str_ends_with($path, '.css') ? 'text/css' : (str_ends_with($path, '.jpg') ? 'image/jpeg' : 'text/javascript')));
    header('Cache-Control: no-store');
    readfile($path === '/assets/jaipur-photo.jpg' ? __DIR__.'/jaipur-photo.jpg' : __DIR__.'/'.basename($path));
    exit;
}
if (str_starts_with($path, '/assets/')) return false;
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET','HEAD'], true)) {
    http_response_code(405);
    exit('Read-only design preview.');
}
chdir(dirname(__DIR__,3));
ini_set('display_errors','0');
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->booted(function () use ($app) {
    $app['view']->getFinder()->prependLocation(__DIR__);
});
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle($request = Illuminate\Http\Request::capture());
$response->headers->set('X-Robots-Tag', 'noindex');
$response->send();
$kernel->terminate($request, $response);

