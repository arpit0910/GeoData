<?php
// Only publish the generated static preview on loopback.
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__,2));
require 'vendor/autoload.php';
$app=require 'bootstrap/app.php';
$request=Illuminate\Http\Request::create('http://127.0.0.1:8000/', 'GET');
$app->make(Illuminate\Contracts\Http\Kernel::class)->handle($request);
$out=storage_path('framework/cache/setugeo-preview/cinema/');
if(!is_dir($out)) mkdir($out,0755,true);
foreach(['public/assets/img/logo.png','public/assets/inter.woff2','public/assets/img/favicon.png','node_modules/gsap/dist/gsap.min.js','node_modules/gsap/dist/ScrollTrigger.min.js',__DIR__.'/story.css',__DIR__.'/story.js'] as $file) copy($file,$out.basename($file));
$catalog=app(App\Services\PublicPlanCatalog::class)->data();
$items=app(App\Services\PublicExplorer::class)->data()['items'];
$html=view()->file(__DIR__.'/story.blade.php',compact('items')+$catalog)->render();
file_put_contents($out.'index.html',$html);
echo strlen($html)." bytes of HTML\n";

