# V2 public route inventory

The original audit inspected 464 Laravel routes. The catalogue was added during the cinematic redesign. The table covers public views, authentication and their supporting actions. The protected API, dashboard, admin and internal routes remain unchanged. See [delivery](delivery.md) for the browser matrix, coverage limits and PHP checks.

|Name|Method and URL|Action|View or result|Function|V2 state|V2 checks|
|---|---|---|---|---|---|---|
|home|GET /|HomeController@index|website.home|Solutions config, plan catalog, FAQ|Integrated|Local browser|
|apis|GET /apis|HomeController@catalogue|website.catalogue|Search, workflows, coverage and sample requests|Integrated|Local browser|
|about|GET /about|HomeController@about|website.about|Public Blade layout|Integrated|Local browser|
|api.market.demo.data|GET /api/market-demo/data|MarketController@data|Data / binary|Public Blade layout|Preserved|Outside visual matrix|
|api.market.data|GET /api/market/data|MarketController@data|Data / binary|Public Blade layout|Preserved|Outside visual matrix|
|profile.complete|GET /complete-profile|AuthController@completeProfile|auth.complete-profile|Session, guards, CSRF, password broker|Integrated|Rendered fixture|
|profile.complete.post|POST /complete-profile|AuthController@saveProfile|POST handler|Session, guards, CSRF, password broker|Preserved|Outside visual matrix|
|contact|GET /contact|HomeController@contact|website.contact|WebsiteQuery, CSRF, flash session|Integrated|Local browser|
|contact.post|POST /contact|HomeController@sendContact|POST handler|WebsiteQuery, CSRF, flash session|Preserved|Outside visual matrix|
|docs|GET /docs|HomeController@docs|website.docs|Public Blade layout|Integrated|Local browser|
|faq|GET /faq|HomeController@faq|website.faq|Public Blade layout|Integrated|Local browser|
|password.request|GET /forgot-password|PasswordResetController@showLinkRequestForm|auth.forgot-password|Session, guards, CSRF, password broker|Integrated|Local browser|
|password.email|POST /forgot-password|PasswordResetController@sendResetLinkEmail|POST handler|Session, guards, CSRF, password broker|Preserved|Outside visual matrix|
|landing.v1|GET /landing-v1|HomeController@landing|website.home|Public Blade layout|Integrated|Local browser|
|landing.v2|GET /landing-v2|HomeController@landing|website.home|Public Blade layout|Integrated|Local browser|
|landing.v3|GET /landing-v3|HomeController@landing|website.home|Public Blade layout|Integrated|Local browser|
|login|GET /login|AuthController@showLoginForm|auth.login|Session, guards, CSRF, password broker|Integrated|Local browser|
|login.post|POST /login|AuthController@login|POST handler|Session, guards, CSRF, password broker|Preserved|Outside visual matrix|
|logout|POST /logout|AuthController@logout|POST handler|Session, guards, CSRF, password broker|Preserved|Outside visual matrix|
|market.index|GET /market|MarketController@index|website.market|MarketController, quote/history models, market styles|Integrated|Local browser|
|—|GET /market-demo|Closure|Redirect|Public Blade layout|Preserved|Outside visual matrix|
|market.corporate-actions|GET /market/corporate-actions|MarketController@corporateActions|website.market-actions|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.data|GET /market/data|MarketController@data|Data / binary|MarketController, quote/history models, market styles|Preserved|Outside visual matrix|
|—|GET /market/demo|Closure|Redirect|Public Blade layout|Preserved|Outside visual matrix|
|market.fundamentals|GET /market/fundamentals|MarketController@fundamentals|website.market-fundamentals|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.fundamentals.show|GET /market/fundamentals/{companyFundamental}|MarketController@fundamental|website.market-fundamental-show|MarketController, quote/history models, market styles|Integrated|Rendered fixture|
|market.indices|GET /market/indices|MarketController@indices|website.market-indices|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.indices.show|GET /market/indices/{index}|MarketController@indexDetail|website.market-index-show|MarketController, quote/history models, market styles|Integrated|Rendered fixture|
|market.live|GET /market/live|ViewController|market.live|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.mutual-funds|GET /market/mutual-funds|MarketController@mutualFunds|website.market-mutual-funds|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.mutual-funds.details|GET /market/mutual-funds/details|MarketController@mutualFundDetails|website.market-mutual-funds-details|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.news|GET /market/news|MarketController@news|website.market-news|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.news.show|GET /market/news/{marketNews}|MarketController@newsDetail|website.market-news-show|MarketController, quote/history models, market styles|Integrated|Rendered fixture|
|market.news.thumbnail|GET /market/news/{marketNews}/thumbnail|MarketController@newsThumbnail|Data / binary|MarketController, quote/history models, market styles|Preserved|Outside visual matrix|
|market.nudges|GET /market/nudges|MarketController@nudges|website.market-nudges|MarketController, quote/history models, market styles|Integrated|Local browser|
|market.stocks|GET /market/stocks|MarketController@stocks|website.market-stocks|MarketController, quote/history models, market styles|Integrated|Local browser|
|pricing|GET /pricing|SubscriptionController@pricing|subscriptions.pricing|Plans, subscriptions, Razorpay flags|Integrated|Local browser|
|pricing.coupon.validate|POST /pricing/coupon|SubscriptionController@validateCoupon|POST handler|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|pricing.verify|POST /pricing/payment/verify|SubscriptionController@verifyPayment|POST handler|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|pricing.order|POST /pricing/plans/{plan}/order|SubscriptionController@createOrder|POST handler|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|pricing.purchase|POST /pricing/plans/{plan}/purchase|SubscriptionController@purchaseWithoutGateway|POST handler|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|pricing.topup.order|POST /pricing/topup/order|SubscriptionController@createTopupOrder|POST handler|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|pricing.topup.verify|POST /pricing/topup/verify|SubscriptionController@verifyTopupPayment|POST handler|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|privacy|GET /privacy|HomeController@privacy|website.privacy|Public Blade layout|Integrated|Local browser|
|register|GET /register|AuthController@showRegistrationForm|auth.register|Session, guards, CSRF, password broker|Integrated|Local browser|
|register.post|POST /register|AuthController@register|POST handler|Session, guards, CSRF, password broker|Preserved|Outside visual matrix|
|password.update|POST /reset-password|PasswordResetController@reset|POST handler|Session, guards, CSRF, password broker|Preserved|Outside visual matrix|
|password.reset|GET /reset-password/{token}|PasswordResetController@showResetForm|auth.reset-password|Session, guards, CSRF, password broker|Integrated|Local browser|
|sanctum.csrf-cookie|GET /sanctum/csrf-cookie|CsrfCookieController@show|Data / binary|Public Blade layout|Preserved|Outside visual matrix|
|sitemap|GET /sitemap.xml|SitemapController|seo.sitemap|Public Blade layout|Preserved|Outside visual matrix|
|solutions.show|GET /solutions/{slug}|HomeController@solution|website.solution|Solutions config, plan catalog, FAQ|Integrated|Local browser|
|status|GET /status|HomeController@status|website.status|Public Blade layout|Integrated|Local browser|
|subscription.pricing|GET /subscribe|RedirectController|Redirect|Public Blade layout|Preserved|Outside visual matrix|
|technology-news.index|GET /technology-news|TechnologyNewsController@index|website.technology-news|Published articles, source policy, pagination, throttle|Integrated|Local browser|
|technology-news.show|GET /technology-news/{slug}|TechnologyNewsController@show|website.technology-news-show|Published articles, source policy, pagination, throttle|Integrated|Local browser|
|terms|GET /terms|HomeController@terms|website.terms|Public Blade layout|Integrated|Local browser|
|pricing.receipt|GET /transactions/{transaction}/receipt|SubscriptionController@downloadReceipt|subscriptions.receipt|Plans, subscriptions, Razorpay flags|Preserved|Outside visual matrix|
|—|GET /{fallbackPlaceholder}|Closure|errors.404|Public Blade layout|Integrated|Local browser|
