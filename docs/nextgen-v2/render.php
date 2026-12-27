<?php
// Local visual review only. No new web routes, authentication or writes to product data.
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__,2));
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$request = Illuminate\Http\Request::create('http://127.0.0.1:8000/', 'GET');
$app->make(Illuminate\Contracts\Http\Kernel::class)->handle($request);
$out = storage_path('framework/cache/setugeo-preview/v2/');
if (!is_dir($out)) mkdir($out,0755,true);
foreach (['public/assets/img/logo.png','public/assets/img/favicon.png','public/assets/inter.woff2',__DIR__.'/design.css',__DIR__.'/demo.js','public/assets/examples.js'] as $file) copy($file,$out.basename($file));
$catalog = app(App\Services\PublicPlanCatalog::class)->data();
$benchmarks = app(App\Services\PublicMarketPreview::class)->benchmarks();
$cases = config('public_examples');
$indices = [];
foreach (app(App\Services\IndexService::class)->getSnapshot() as $index) {
    if (in_array($index['code'], ['NIFTY_50','NIFTY_BANK']) && isset($index['close'])) {
        $indices[$index['code']] = [array_intersect_key($index,array_flip(['name','open','high','low','close','change_percent','updated_at']))];
    }
}
$funds = [];
$rows = Illuminate\Support\Facades\DB::table('mutual_funds as m')
    ->join('mutual_fund_prices as p','m.isin','=','p.isin')
    ->where('m.is_active',1)->whereNotNull('p.nav')->orderByDesc('p.nav_date')->limit(40)
    ->get(['m.isin','m.scheme_name','p.nav','p.nav_date']);
foreach ($rows->unique('scheme_name')->take(2) as $row) {
    $funds[$row->isin] = [(array) $row];
}
$items = [
    'Location' => [$cases['pincode-address']['path'],$cases['pincode-address']['samples'],'Fill in the city and state at checkout.'],
    'Banking' => [$cases['banking-currency']['path'],$cases['banking-currency']['samples'],'Confirm a branch before saving a beneficiary.'],
    'Stocks' => ['indices/snapshot', $indices, 'Compare the trading range with the closing level.'],
    'Funds' => ['mf/list?search=', $funds, 'Show a scheme’s NAV alongside its publication date.'],
];
$contracts = [];
foreach ($items as $name=>[$prefix,$samples]) {
    if (!$samples) continue;
    $contracts[$name] = ['path'=>$prefix,'samples'=>$samples,'label'=>$name.' sample'];
}
view()->addNamespace('concept', __DIR__);
foreach ($items as [$prefix,$samples]) foreach ($samples as $value=>$data) {
    $route = app('router')->getRoutes()->match(Illuminate\Http\Request::create('/api/v1/'.$prefix.($prefix==='indices/snapshot'?'':$value)));
    if (!in_array('auth:sanctum',$route->middleware())) throw new RuntimeException($prefix);
}
foreach (['index','atlas','location','docs','pricing','market','system'] as $page) {
    $html = view()->file(__DIR__.'/concept.blade.php',compact('page','benchmarks','items','contracts')+$catalog)->render();
    file_put_contents($out.$page.'.html',$html);
    if ($page==='index') {
        $js = file_get_contents($out.'examples.js');
        $js = str_replace('demo.path + encodeURIComponent(param.value)', "demo.path === 'indices/snapshot' ? demo.path : demo.path + encodeURIComponent(param.value)", $js);
        file_put_contents($out.'examples.js',$js);
    }
    echo "$page ".strlen($html).PHP_EOL;
}

