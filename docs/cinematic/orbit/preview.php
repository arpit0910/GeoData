<?php
// php -S 127.0.0.1:8033 -t public docs/cinematic/orbit/preview.php
if (PHP_SAPI !== 'cli-server' || $_SERVER['REMOTE_ADDR'] !== '127.0.0.1') exit;
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (in_array($path, ['/orbit.css','/orbit.js','/display.woff2'], true)) {
    header('Content-Type: '.match($path){'/orbit.css'=>'text/css','/display.woff2'=>'font/woff2',default=>'text/javascript'});
    readfile(__DIR__.$path);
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

