<?php

return [
    // Optional CA bundle for installations without a system PHP trust store.
    'ca_bundle' => env('MARKET_DATA_CA_BUNDLE'),
    'amfi_ca_bundle' => env('AMFI_CA_BUNDLE', env('MARKET_DATA_CA_BUNDLE')),
    'thumbnail_tesseract' => env('MARKET_NEWS_TESSERACT'),

    'equity_icons' => [
        'url' => env('EQUITY_ICON_URL', 'https://company-logo.shareperks.in/logo/{isin}/icon.svg'),
    ],

    'amc_icons' => [
        // Official AMC source where AMFI does not yet publish an icon.
        'sources' => [
            91 => 'https://carnelianmf.com/_files/media/01a0c7ec-70f3-7059-a143-544f8e604e61/carnelian-favicon.ico',
        ],
    ],

    'upstox' => [
        'analytics_token' => env('UPSTOX_ANALYTICS_TOKEN'),
        'access_token' => env('UPSTOX_ACCESS_TOKEN') ?: env('UPSTOX_TOKEN'),
        'client_id' => env('UPSTOX_CLIENT_ID') ?: env('UPSTOX_API_KEY'),
        'client_secret' => env('UPSTOX_CLIENT_SECRET') ?: env('UPSTOX_API_SECRET'),
        'notifier_secret' => env('UPSTOX_NOTIFIER_SECRET')
            ?: hash('sha256', (string) env('APP_KEY').'|upstox-token-notifier'),
        'token_lifetime_years' => (int) env('UPSTOX_TOKEN_LIFETIME_YEARS', 10),
        'token_request_url' => env('UPSTOX_TOKEN_REQUEST_URL', 'https://api.upstox.com/v3/login/auth/token/request'),
        'fundamentals_url' => env('UPSTOX_FUNDAMENTALS_URL', 'https://api.upstox.com/v2/fundamentals'),
        'instruments_url' => env('UPSTOX_INSTRUMENTS_URL')
            ?: 'https://assets.upstox.com/market-quote/instruments/exchange/complete.json.gz',
        'mf_instruments_url' => env('UPSTOX_MF_INSTRUMENTS_URL')
            ?: 'https://assets.upstox.com/market-quote/instruments/exchange/mf-instruments.json.gz',
        'global_instruments_url' => env('UPSTOX_GLOBAL_INSTRUMENTS_URL', 'https://assets.upstox.com/market-quote/instruments/exchange/global.json.gz'),
        'quote_url' => env('UPSTOX_QUOTE_URL', 'https://api.upstox.com/v3/market-quote/quotes'),
        'ltp_url' => env('UPSTOX_LTP_URL', 'https://api.upstox.com/v3/market-quote/ltp'),
        'corporate_actions_url' => env('UPSTOX_CORPORATE_ACTIONS_URL', 'https://api.upstox.com/v2/fundamentals'),
        'news_url' => env('UPSTOX_NEWS_URL', 'https://api.upstox.com/v2/news'),
        'news_max_batches' => (int) env('UPSTOX_NEWS_MAX_BATCHES', 20),
        'ipos_url' => env('UPSTOX_IPOS_URL', 'https://api.upstox.com/v2/ipos'),
        'fii_url' => env('UPSTOX_FII_URL', 'https://api.upstox.com/v2/market/fii'),
        'dii_url' => env('UPSTOX_DII_URL', 'https://api.upstox.com/v2/market/dii'),
    ],
];
