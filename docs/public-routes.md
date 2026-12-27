# SetuGeo public route inventory

Baseline e5152dc, Laravel 9.52.21, Sanctum, Blade, Mix 6. Inspected 464 registered routes. Shared public layout uses Inter, Tailwind, Alpine, Font Awesome, Blade stacks, canonical and social metadata. No browser analytics integration found. Original public/assets/img/logo.png SHA256 9E4D10169EE42181541998018F5F1AB494A32FECE5F482948D63C8A401DC9A54. Existing plan data comes from PublicPlanCatalog, Plan features and benefits. Payment modes remain config/services.php settings. Test baseline 93 passing, 496 assertions. Screenshots in the local QA cache include 1360.png and 390.png.

|Method and path|Action|Blade view or output|Dependencies|
|---|---|---|---|
|GET /|HomeController@index|website.home|Solutions config, plan catalog, FAQ|
|GET /about|HomeController@about|website.about|Public Blade layout|
|GET /api/market-demo/data|MarketController@data|Data / binary|Public Blade layout|
|GET /api/market/data|MarketController@data|Data / binary|Public Blade layout|
|GET /complete-profile|AuthController@completeProfile|auth.complete-profile|Session, guards, CSRF, password broker|
|POST /complete-profile|AuthController@saveProfile|POST handler|Session, guards, CSRF, password broker|
|GET /contact|HomeController@contact|website.contact|WebsiteQuery, CSRF, flash session|
|POST /contact|HomeController@sendContact|POST handler|WebsiteQuery, CSRF, flash session|
|GET /docs|HomeController@docs|website.docs|Public Blade layout|
|GET /faq|HomeController@faq|website.faq|Public Blade layout|
|GET /forgot-password|PasswordResetController@showLinkRequestForm|auth.forgot-password|Session, guards, CSRF, password broker|
|POST /forgot-password|PasswordResetController@sendResetLinkEmail|POST handler|Session, guards, CSRF, password broker|
|GET /landing-v1|HomeController@landing|website.home|Public Blade layout|
|GET /landing-v2|HomeController@landing|website.home|Public Blade layout|
|GET /landing-v3|HomeController@landing|website.home|Public Blade layout|
|GET /login|AuthController@showLoginForm|auth.login|Session, guards, CSRF, password broker|
|POST /login|AuthController@login|POST handler|Session, guards, CSRF, password broker|
|POST /logout|AuthController@logout|POST handler|Session, guards, CSRF, password broker|
|GET /market|MarketController@index|website.market|MarketController, quote/history models, market styles|
|GET /market-demo|Closure|Redirect|Public Blade layout|
|GET /market/corporate-actions|MarketController@corporateActions|website.market-actions|MarketController, quote/history models, market styles|
|GET /market/data|MarketController@data|Data / binary|MarketController, quote/history models, market styles|
|GET /market/demo|Closure|Redirect|Public Blade layout|
|GET /market/fundamentals|MarketController@fundamentals|website.market-fundamentals|MarketController, quote/history models, market styles|
|GET /market/fundamentals/{companyFundamental}|MarketController@fundamental|website.market-fundamental-show|MarketController, quote/history models, market styles|
|GET /market/indices|MarketController@indices|website.market-indices|MarketController, quote/history models, market styles|
|GET /market/indices/{index}|MarketController@indexDetail|website.market-index-show|MarketController, quote/history models, market styles|
|GET /market/live|ViewController|market.live|MarketController, quote/history models, market styles|
|GET /market/mutual-funds|MarketController@mutualFunds|website.market-mutual-funds|MarketController, quote/history models, market styles|
|GET /market/mutual-funds/details|MarketController@mutualFundDetails|website.market-mutual-funds-details|MarketController, quote/history models, market styles|
|GET /market/news|MarketController@news|website.market-news|MarketController, quote/history models, market styles|
|GET /market/news/{marketNews}|MarketController@newsDetail|website.market-news-show|MarketController, quote/history models, market styles|
|GET /market/news/{marketNews}/thumbnail|MarketController@newsThumbnail|Data / binary|MarketController, quote/history models, market styles|
|GET /market/nudges|MarketController@nudges|website.market-nudges|MarketController, quote/history models, market styles|
|GET /market/stocks|MarketController@stocks|website.market-stocks|MarketController, quote/history models, market styles|
|GET /pricing|SubscriptionController@pricing|subscriptions.pricing|Plans, subscriptions, Razorpay flags|
|POST /pricing/coupon|SubscriptionController@validateCoupon|POST handler|Plans, subscriptions, Razorpay flags|
|POST /pricing/payment/verify|SubscriptionController@verifyPayment|POST handler|Plans, subscriptions, Razorpay flags|
|POST /pricing/plans/{plan}/order|SubscriptionController@createOrder|POST handler|Plans, subscriptions, Razorpay flags|
|POST /pricing/plans/{plan}/purchase|SubscriptionController@purchaseWithoutGateway|POST handler|Plans, subscriptions, Razorpay flags|
|POST /pricing/topup/order|SubscriptionController@createTopupOrder|POST handler|Plans, subscriptions, Razorpay flags|
|POST /pricing/topup/verify|SubscriptionController@verifyTopupPayment|POST handler|Plans, subscriptions, Razorpay flags|
|GET /privacy|HomeController@privacy|website.privacy|Public Blade layout|
|GET /register|AuthController@showRegistrationForm|auth.register|Session, guards, CSRF, password broker|
|POST /register|AuthController@register|POST handler|Session, guards, CSRF, password broker|
|POST /reset-password|PasswordResetController@reset|POST handler|Session, guards, CSRF, password broker|
|GET /reset-password/{token}|PasswordResetController@showResetForm|auth.reset-password|Session, guards, CSRF, password broker|
|GET /sanctum/csrf-cookie|CsrfCookieController@show|Data / binary|Public Blade layout|
|GET /sitemap.xml|SitemapController|seo.sitemap|Public Blade layout|
|GET /solutions/{slug}|HomeController@solution|website.solution|Solutions config, plan catalog, FAQ|
|GET /status|HomeController@status|website.status|Public Blade layout|
|GET /subscribe|RedirectController|Redirect|Public Blade layout|
|GET /technology-news|TechnologyNewsController@index|website.technology-news|Published articles, source policy, pagination, throttle|
|GET /technology-news/{slug}|TechnologyNewsController@show|website.technology-news-show|Published articles, source policy, pagination, throttle|
|GET /terms|HomeController@terms|website.terms|Public Blade layout|
|GET /transactions/{transaction}/receipt|SubscriptionController@downloadReceipt|subscriptions.receipt|Plans, subscriptions, Razorpay flags|
|GET /{fallbackPlaceholder}|Closure|errors.404|Public Blade layout|

The four solution slugs are pincode-address, banking-currency, stocks-mutual-funds and rc-verification-challan. Auth and market.live were standalone layouts. The three noindex landing aliases keep their original URLs and canonical homepage. No public email verification route. Dashboard, admin, API middleware and scheduled ingestion are outside the redesign.
