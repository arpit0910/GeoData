<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/technology-news.php';
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApiLogController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\SubRegionController;
use App\Http\Controllers\Admin\TimezoneController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\PincodeController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\SubscriptionFeatureController;
use App\Http\Controllers\Admin\WebsiteQueryController;
use App\Http\Controllers\Admin\SubscriptionAdminController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\TicketCategoryController;
use App\Http\Controllers\Admin\TicketSubCategoryController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\CurrencyConversionController as AdminCurrencyConversionController;
use App\Http\Controllers\Admin\BankController;
use App\Http\Controllers\Admin\BankBranchController;
use App\Http\Controllers\Admin\ApiTesterController;
use App\Http\Controllers\CurrencyConversionController;
use App\Http\Controllers\ApiAccessController;
use App\Http\Controllers\Admin\ExchangeCalendarEventController;
use App\Http\Controllers\Admin\CorporateActionController;
use App\Http\Controllers\Admin\MarketDatasetController;
use App\Http\Controllers\Admin\MarketNewsController;
use App\Http\Controllers\Admin\StockNudgeController as AdminStockNudgeController;
use App\Http\Controllers\SitemapController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/apis', [HomeController::class, 'catalogue'])->name('apis');
Route::get('/solutions/{slug}', [HomeController::class, 'solution'])->name('solutions.show');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/landing-v1', [HomeController::class, 'landing'])->name('landing.v1');
Route::get('/landing-v2', [HomeController::class, 'landing'])->name('landing.v2');
Route::get('/landing-v3', [HomeController::class, 'landing'])->name('landing.v3');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->middleware('throttle:8,1,public-contact')->name('contact.post');
Route::get('/pricing', [SubscriptionController::class, 'pricing'])->name('pricing');
Route::redirect('/subscribe', '/pricing')->name('subscription.pricing');

Route::get('/docs', [HomeController::class, 'docs'])->name('docs');
Route::get('/status', [HomeController::class, 'status'])->name('status');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::view('/market/live', 'market.live')->name('market.live');
Route::get('/market', [\App\Http\Controllers\MarketController::class, 'index'])->name('market.index');
Route::get('/market/stocks', [\App\Http\Controllers\MarketController::class, 'stocks'])->name('market.stocks');
Route::get('/market/indices', [\App\Http\Controllers\MarketController::class, 'indices'])->name('market.indices');
Route::get('/market/indices/{index}', [\App\Http\Controllers\MarketController::class, 'indexDetail'])
    ->where('index', '[A-Za-z0-9_-]+')
    ->name('market.indices.show');
Route::get('/market/mutual-funds', [\App\Http\Controllers\MarketController::class, 'mutualFunds'])->name('market.mutual-funds');
Route::get('/market/mutual-funds/details', [\App\Http\Controllers\MarketController::class, 'mutualFundDetails'])->name('market.mutual-funds.details');
Route::get('/market/news', [\App\Http\Controllers\MarketController::class, 'news'])->name('market.news');
Route::get('/market/news/{marketNews}/thumbnail', [\App\Http\Controllers\MarketController::class, 'newsThumbnail'])
    ->whereNumber('marketNews')
    ->name('market.news.thumbnail');
Route::get('/market/news/{marketNews}', [\App\Http\Controllers\MarketController::class, 'newsDetail'])->name('market.news.show');
Route::get('/market/fundamentals', [\App\Http\Controllers\MarketController::class, 'fundamentals'])->name('market.fundamentals');
Route::get('/market/fundamentals/{companyFundamental}', [\App\Http\Controllers\MarketController::class, 'fundamental'])->name('market.fundamentals.show');
Route::get('/market/corporate-actions', [\App\Http\Controllers\MarketController::class, 'corporateActions'])->name('market.corporate-actions');
Route::get('/market/nudges', [\App\Http\Controllers\MarketController::class, 'nudges'])->name('market.nudges');
Route::get('/market/data', [\App\Http\Controllers\MarketController::class, 'data'])->name('market.data');
Route::get('/api/market/data', [\App\Http\Controllers\MarketController::class, 'data'])->name('api.market.data');
Route::get('/market-demo', fn () => redirect()->route('market.index'));
Route::get('/market/demo', fn () => redirect()->route('market.index'));
Route::get('/api/market-demo/data', [\App\Http\Controllers\MarketController::class, 'data'])->name('api.market.demo.data');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'profile.complete.check', 'subscribed'])->name('dashboard');

Route::get('/available-apis', [ApiAccessController::class, 'index'])
    ->middleware(['auth', 'profile.complete.check', 'subscribed'])
    ->name('available-apis.index');

Route::middleware(['auth', 'admin'])->group(function () {

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/list', [UserController::class, 'index'])->name('list');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::get('/show/{user}', [UserController::class, 'show'])->name('show');
        Route::get('/edit/{user}', [UserController::class, 'edit'])->name('edit');
        Route::put('/update/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/delete/{user}', [UserController::class, 'destroy'])->name('destroy');
        Route::post('/toggle-status/{user}', [UserController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{user}/generate-api-report', [UserController::class, 'generateApiReport'])->name('generate-api-report');
    });

    Route::prefix('countries')->name('countries.')->group(function () {
        Route::get('/', [CountryController::class, 'index'])->name('index');
        Route::post('/import', [CountryController::class, 'import'])->name('import');
        Route::get('/create', [CountryController::class, 'create'])->name('create');
        Route::post('/', [CountryController::class, 'store'])->name('store');
        Route::get('/{country}/edit', [CountryController::class, 'edit'])->name('edit');
        Route::put('/{country}', [CountryController::class, 'update'])->name('update');
        Route::delete('/{country}', [CountryController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('regions')->name('regions.')->group(function () {
        Route::get('/', [RegionController::class, 'index'])->name('index');
        Route::post('/import', [RegionController::class, 'import'])->name('import');
        Route::get('/create', [RegionController::class, 'create'])->name('create');
        Route::post('/', [RegionController::class, 'store'])->name('store');
        Route::get('/{region}/edit', [RegionController::class, 'edit'])->name('edit');
        Route::put('/{region}', [RegionController::class, 'update'])->name('update');
        Route::delete('/{region}', [RegionController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('subregions')->name('subregions.')->group(function () {
        Route::get('/', [SubRegionController::class, 'index'])->name('index');
        Route::post('/import', [SubRegionController::class, 'import'])->name('import');
        Route::get('/create', [SubRegionController::class, 'create'])->name('create');
        Route::post('/', [SubRegionController::class, 'store'])->name('store');
        Route::get('/{subregion}/edit', [SubRegionController::class, 'edit'])->name('edit');
        Route::put('/{subregion}', [SubRegionController::class, 'update'])->name('update');
        Route::delete('/{subregion}', [SubRegionController::class, 'destroy'])->name('destroy');
    });

    Route::get('countries/{country}/timezones', [TimezoneController::class, 'getByCountry'])->name('countries.timezones');
    Route::post('timezones/import', [TimezoneController::class, 'import'])->name('timezones.import');
    Route::resource('timezones', TimezoneController::class);

    Route::post('states/import', [StateController::class, 'import'])->name('states.import');
    Route::resource('states', StateController::class);

    Route::post('cities/import', [CityController::class, 'import'])->name('cities.import');
    Route::resource('cities', CityController::class);

    Route::resource('banks', BankController::class);
    Route::resource('bank-branches', BankBranchController::class);

    Route::post('pincodes/upload-chunk', [PincodeController::class, 'uploadChunk'])->name('pincodes.uploadChunk');
    Route::get('pincodes/states/{country}', [PincodeController::class, 'statesByCountry'])->name('pincodes.states-by-country');
    Route::get('pincodes/cities/{state}', [PincodeController::class, 'citiesByState'])->name('pincodes.cities-by-state');
    Route::resource('pincodes', PincodeController::class);

    Route::prefix('plans')->name('plans.')->group(function () {
        Route::get('/', [PlanController::class, 'index'])->name('index');
        Route::get('/create', [PlanController::class, 'create'])->name('create');
        Route::post('/', [PlanController::class, 'store'])->name('store');
        Route::get('/{plan}/edit', [PlanController::class, 'edit'])->name('edit');
        Route::put('/{plan}', [PlanController::class, 'update'])->name('update');
        Route::delete('/{plan}', [PlanController::class, 'destroy'])->name('destroy');
        Route::post('/{plan}/toggle-status', [PlanController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{plan}/sync', [PlanController::class, 'syncToGateway'])->name('sync');
    });

    Route::prefix('subscription-features')->name('subscription-features.')->group(function () {
        Route::get('/', [SubscriptionFeatureController::class, 'index'])->name('index');
        Route::get('/create', [SubscriptionFeatureController::class, 'create'])->name('create');
        Route::post('/', [SubscriptionFeatureController::class, 'store'])->name('store');
        Route::get('/{subscriptionFeature}/edit', [SubscriptionFeatureController::class, 'edit'])->name('edit');
        Route::put('/{subscriptionFeature}', [SubscriptionFeatureController::class, 'update'])->name('update');
        Route::delete('/{subscriptionFeature}', [SubscriptionFeatureController::class, 'destroy'])->name('destroy');
        Route::post('/{subscriptionFeature}/toggle-status', [SubscriptionFeatureController::class, 'toggleStatus'])->name('toggle-status');
    });

    Route::prefix('admin/subscriptions')->name('admin.subscriptions.')->group(function () {
        Route::get('/', [SubscriptionAdminController::class, 'index'])->name('index');
        Route::get('/{subscription}', [SubscriptionAdminController::class, 'show'])->name('show');
        Route::post('/{subscription}/assign-plan', [SubscriptionAdminController::class, 'assignPlan'])->name('assign-plan');
        Route::post('/{subscription}/assign-credits', [SubscriptionAdminController::class, 'assignCredits'])->name('assign-credits');
    });

    Route::resource('coupons', CouponController::class, ['as' => 'admin']);
    Route::post('coupons/{coupon}/toggle-status', [CouponController::class, 'toggleStatus'])->name('admin.coupons.toggle-status');

    Route::prefix('admin-transactions')->name('admin.transactions.')->group(function () {
        Route::get('/', [TransactionController::class, 'index'])->name('index');
        Route::get('/{transaction}', [TransactionController::class, 'show'])->name('show');
    });

    Route::prefix('website-queries')->name('admin.website-queries.')->group(function () {
        Route::get('/', [WebsiteQueryController::class, 'index'])->name('index');
        Route::get('/{websiteQuery}', [WebsiteQueryController::class, 'show'])->name('show');
        Route::delete('/{websiteQuery}', [WebsiteQueryController::class, 'destroy'])->name('destroy');
        Route::post('/{websiteQuery}/mark-viewed', [WebsiteQueryController::class, 'markAsViewed'])->name('mark-viewed');
    });

    // Ticketing System
    Route::resource('ticket-categories', TicketCategoryController::class, ['as' => 'admin']);
    Route::post('ticket-categories/{ticketCategory}/toggle-status', [TicketCategoryController::class, 'toggleStatus'])->name('admin.ticket-categories.toggle-status');

    Route::resource('ticket-sub-categories', TicketSubCategoryController::class, ['as' => 'admin']);
    Route::post('ticket-sub-categories/{ticketSubCategory}/toggle-status', [TicketSubCategoryController::class, 'toggleStatus'])->name('admin.ticket-sub-categories.toggle-status');

    Route::prefix('tickets')->name('admin.tickets.')->group(function () {
        Route::get('/', [AdminTicketController::class, 'index'])->name('index');
        Route::get('/{ticket}', [AdminTicketController::class, 'show'])->name('show');
        Route::post('/{ticket}/resolve', [AdminTicketController::class, 'resolve'])->name('resolve');
    });

    // FAQ Management
    Route::resource('faqs', AdminFaqController::class);
    Route::post('faqs/{faq}/toggle-status', [AdminFaqController::class, 'toggleStatus'])->name('faqs.toggle-status');

    // Currency Conversions
    Route::prefix('currency-conversions')->name('admin.currency-conversions.')->group(function () {
        Route::get('/', [AdminCurrencyConversionController::class, 'index'])->name('index');
        Route::post('/sync', [AdminCurrencyConversionController::class, 'sync'])->name('sync');
    });

    // Equity Management
    Route::resource('admin/exchange-calendar', ExchangeCalendarEventController::class, [
        'as' => 'admin',
        'parameters' => ['exchange-calendar' => 'exchangeCalendar'],
    ]);

    Route::prefix('equities')->name('equities.')->group(function () {
        Route::get('/quotes', [App\Http\Controllers\Admin\EquityQuoteController::class, 'index'])->name('quotes');
        Route::post('/quotes/sync', [App\Http\Controllers\Admin\EquityQuoteController::class, 'sync'])->name('quotes.sync');
        Route::get('/', [App\Http\Controllers\Admin\EquityController::class, 'index'])->name('index');
        Route::get('/prices', [App\Http\Controllers\Admin\EquityController::class, 'prices'])->name('prices');
        Route::get('/prices/data', [App\Http\Controllers\Admin\EquityController::class, 'pricesData'])->name('prices.data');
        Route::get('/prices/{price}', [App\Http\Controllers\Admin\EquityController::class, 'priceDetail'])->name('prices.show');
        Route::get('/export', [App\Http\Controllers\Admin\EquityController::class, 'export'])->name('export');
        Route::post('/import', [App\Http\Controllers\Admin\EquityController::class, 'import'])->name('import');
        Route::post('/market-data/import', [App\Http\Controllers\Admin\EquityController::class, 'importUpstox'])->name('market-data.import');
        Route::post('/market-data/import/chunk', [App\Http\Controllers\Admin\EquityController::class, 'importUpstoxChunk'])->name('market-data.import.chunk');
        Route::post('/sync-logos', [App\Http\Controllers\Admin\EquityController::class, 'syncLogos'])->name('sync-logos');
        Route::post('/sync', [App\Http\Controllers\Admin\EquityController::class, 'sync'])->name('sync');

        Route::get('/{equity}/edit', [App\Http\Controllers\Admin\EquityController::class, 'edit'])->name('edit');
        Route::put('/{equity}', [App\Http\Controllers\Admin\EquityController::class, 'update'])->name('update');
        Route::get('/{equity}', [App\Http\Controllers\Admin\EquityController::class, 'show'])->name('show');
    });

    // Index Management
    Route::prefix('indices')->name('admin.indices.')->group(function () {
        Route::redirect('/quote', '/indices/quotes');
        Route::get('/quotes', [App\Http\Controllers\Admin\IndexController::class, 'quotes'])->name('quotes');
        Route::post('/quotes/sync', [App\Http\Controllers\Admin\IndexController::class, 'syncQuotes'])->name('quotes.sync');
        Route::get('/', [App\Http\Controllers\Admin\IndexController::class, 'index'])->name('index');
        Route::get('/prices', [App\Http\Controllers\Admin\IndexController::class, 'prices'])->name('prices');
        Route::post('/sync', [App\Http\Controllers\Admin\IndexController::class, 'sync'])->name('sync');
        Route::get('/export', [App\Http\Controllers\Admin\IndexController::class, 'export'])->name('export');
        Route::post('/import', [App\Http\Controllers\Admin\IndexController::class, 'import'])->name('import');
        Route::get('/price/{price}', [App\Http\Controllers\Admin\IndexController::class, 'priceDetail'])->name('prices.show');
        Route::get('/{index}/edit', [App\Http\Controllers\Admin\IndexController::class, 'edit'])->name('edit');
        Route::put('/{index}', [App\Http\Controllers\Admin\IndexController::class, 'update'])->name('update');
        Route::get('/{index}', [App\Http\Controllers\Admin\IndexController::class, 'show'])->name('show');
    });

    // Mutual Funds Management
    Route::prefix('mutual-funds')->name('mutual-funds.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\MfController::class, 'index'])->name('index');
        Route::get('/prices', [App\Http\Controllers\Admin\MfController::class, 'prices'])->name('prices');
        Route::post('/sync', [App\Http\Controllers\Admin\MfController::class, 'sync'])->name('sync');
        Route::get('/{isin}', [App\Http\Controllers\Admin\MfController::class, 'show'])->name('show');
    });

    Route::get('admin/amcs', [App\Http\Controllers\Admin\AmcController::class, 'index'])->name('admin.amcs.index');
    Route::get('admin/amcs/{amc}', [App\Http\Controllers\Admin\AmcController::class, 'show'])->name('admin.amcs.show');

    // Cron Management
    Route::prefix('crons')->name('admin.crons.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\CronController::class, 'index'])->name('index');
        Route::post('/run', [App\Http\Controllers\Admin\CronController::class, 'run'])->name('run');
        Route::post('/upstox-token', [App\Http\Controllers\Admin\CronController::class, 'requestUpstoxToken'])->name('upstox-token');
        Route::get('/logs', [App\Http\Controllers\Admin\CronController::class, 'logs'])->name('logs');
    });

    Route::prefix('admin/market-datasets')->name('admin.market-datasets.')->group(function () {
        Route::get('/insights', [MarketDatasetController::class, 'insights'])->name('insights');
        Route::get('/global-instruments', [MarketDatasetController::class, 'globalInstruments'])->name('global-instruments');
        Route::post('/global-instruments/sync', [MarketDatasetController::class, 'syncGlobalInstruments'])->name('global-instruments.sync');
        Route::get('/company-fundamentals', [MarketDatasetController::class, 'companyFundamentals'])->name('company-fundamentals');
        Route::get('/company-fundamentals/{companyFundamental}', [MarketDatasetController::class, 'showCompanyFundamental'])->name('company-fundamentals.show');
    });

    Route::prefix('admin/corporate-actions')->name('admin.corporate-actions.')->group(function () {
        Route::get('/', [CorporateActionController::class, 'index'])->name('index');
        Route::post('/sync', [CorporateActionController::class, 'sync'])->name('sync');
        Route::get('/{corporateAction}', [CorporateActionController::class, 'show'])->name('show');
    });

    Route::get('admin/market-news', [MarketNewsController::class, 'index'])
        ->name('admin.market-news.index');
    Route::get('admin/nudges', [AdminStockNudgeController::class, 'index'])
        ->name('admin.nudges.index');
    Route::post('admin/market-news/bulk-approve', [MarketNewsController::class, 'bulkApprove'])
        ->name('admin.market-news.bulk-approve');
    Route::post('admin/market-news/bulk-regenerate', [MarketNewsController::class, 'bulkRegenerate'])
        ->name('admin.market-news.bulk-regenerate');
    Route::get('admin/market-news/{marketNews}', [MarketNewsController::class, 'show'])
        ->name('admin.market-news.show');
    Route::post('admin/market-news/{marketNews}/thumbnail', [MarketNewsController::class, 'uploadThumbnail'])
        ->name('admin.market-news.thumbnail');
    Route::post('admin/market-news/{marketNews}/generate-thumbnail', [MarketNewsController::class, 'generateThumbnail'])
        ->name('admin.market-news.generate-thumbnail');
    Route::post('admin/market-news/{marketNews}/regenerate', [MarketNewsController::class, 'regenerate'])
        ->name('admin.market-news.regenerate');
    Route::post('admin/market-news/{marketNews}/approve', [MarketNewsController::class, 'approve'])
        ->name('admin.market-news.approve');
    Route::post('admin/market-news/{marketNews}/publish-source', [MarketNewsController::class, 'publishSource'])
        ->name('admin.market-news.publish-source');
    Route::post('admin/market-news/{marketNews}/unpublish', [MarketNewsController::class, 'unpublish'])
        ->name('admin.market-news.unpublish');

    Route::prefix('admin/api-tester')->name('admin.api-tester.')->group(function () {
        Route::get('/', [ApiTesterController::class, 'index'])->name('index');
        Route::post('/run', [ApiTesterController::class, 'run'])->name('run');
        Route::get('/reports/{reportId}/download', [ApiTesterController::class, 'download'])->name('reports.download');
    });

    // Server Logs
    Route::get('logs', [\App\Http\Controllers\Admin\LogController::class, 'index'])->name('admin.logs');

    // Admin End
});

Route::fallback(function () {
    if (request()->is('api/*')) {
        return response()->json(['success' => false, 'message' => 'API Endpoint not found.'], 404);
    }
    return response()->view('errors.404', [], 404);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/complete-profile', [AuthController::class, 'completeProfile'])->name('profile.complete');
    Route::post('/complete-profile', [AuthController::class, 'saveProfile'])->name('profile.complete.post');
    Route::get('/api/pincode/{pincode}', [PincodeController::class, 'lookup'])->name('api.pincode.lookup');
    Route::get('/api/currency/{currency}', [CurrencyConversionController::class, 'lookup'])->name('api.currency.lookup');

    // Subscription checkout must remain available even when the customer has
    // not completed a profile or does not currently have an active plan.
    Route::post('/pricing/coupon', [SubscriptionController::class, 'validateCoupon'])->name('pricing.coupon.validate');
    Route::post('/pricing/plans/{plan}/purchase', [SubscriptionController::class, 'purchaseWithoutGateway'])->name('pricing.purchase');
    Route::post('/pricing/plans/{plan}/order', [SubscriptionController::class, 'createOrder'])->name('pricing.order');
    Route::post('/pricing/payment/verify', [SubscriptionController::class, 'verifyPayment'])->name('pricing.verify');

    Route::middleware(['profile.complete.check'])->group(function () {
        Route::post('/pricing/topup/order', [SubscriptionController::class, 'createTopupOrder'])->name('pricing.topup.order');
        Route::post('/pricing/topup/verify', [SubscriptionController::class, 'verifyTopupPayment'])->name('pricing.topup.verify');

        Route::middleware(['subscribed'])->group(function () {
            Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
            Route::get('/api-keys', [ProfileController::class, 'apiKeys'])->name('api-keys.index');
            Route::post('/api-keys/regenerate', [ProfileController::class, 'regenerateApiKeys'])->name('api-keys.regenerate');
            Route::get('/api-logs', [ApiLogController::class, 'index'])->name('api-logs.index');
            Route::get('/api-logs/latest-id', [ApiLogController::class, 'latestId'])->name('api-logs.latest-id');
            Route::get('/transactions', [SubscriptionController::class, 'transactions'])->name('transactions.index');
            Route::get('/transactions/{transaction}/receipt', [SubscriptionController::class, 'downloadReceipt'])->name('pricing.receipt');
        });

        // Help & Support (Accessible without subscription)
        Route::get('/help-support', [TicketController::class, 'index'])->name('support.index');
        Route::post('/help-support', [TicketController::class, 'store'])->name('support.store');
        Route::get('/help-support/sub-categories/{category}', [TicketController::class, 'getSubCategories'])->name('support.sub-categories');
    });
});
