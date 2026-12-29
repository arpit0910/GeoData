<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'razorpay' => [
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
    ],

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'ocr' => [
        'url' => env('OCR_SERVICE_URL', 'http://localhost:8001'),
        'key' => env('OCR_SERVICE_API_KEY', 'your-secret-api-key-change-this'),
        'timeout' => (int) env('OCR_SERVICE_TIMEOUT', 30),
        'connect_timeout' => (int) env('OCR_SERVICE_CONNECT_TIMEOUT', 5),
    ],

    'financial_api' => [
        'overview_endpoint' => env('FINANCIAL_API_OVERVIEW_ENDPOINT'),
    ],

    'groq' => [
        'api_key' => env('GROQ_API_KEY'),
        'model' => env('GROQ_NEWS_MODEL', 'openai/gpt-oss-120b'),
        'fallback_models' => env('GROQ_NEWS_FALLBACK_MODELS', 'openai/gpt-oss-20b,qwen/qwen3.8-27b,llama-3.3-70b-versatile,llama-3.1-8b-instant,minimaxai/minimax-m2.7'),
        'verification_models' => env('GROQ_NEWS_VERIFICATION_MODELS', 'openai/gpt-oss-safeguard-20b,openai/gpt-oss-20b,qwen/qwen3.8-27b'),
        'strict_json_models' => env('GROQ_NEWS_STRICT_JSON_MODELS', 'openai/gpt-oss-120b,openai/gpt-oss-20b,openai/gpt-oss-safeguard-20b,qwen/qwen3.8-27b'),
        'model_strategy' => env('GROQ_NEWS_MODEL_STRATEGY', 'round_robin'),
        'endpoint' => env('GROQ_API_ENDPOINT', 'https://api.groq.com/openai/v1/chat/completions'),
        'temperature' => (float) env('GROQ_NEWS_TEMPERATURE', 0.1),
        'timeout' => (int) env('GROQ_API_TIMEOUT', 60),
        'retry_attempts' => (int) env('GROQ_RETRY_ATTEMPTS', 3),
        'retry_initial_delay_ms' => (int) env('GROQ_RETRY_INITIAL_DELAY_MS', 1000),
        'retry_max_delay_ms' => (int) env('GROQ_RETRY_MAX_DELAY_MS', 8000),
        'retry_jitter_ms' => (int) env('GROQ_RETRY_JITTER_MS', 250),
        'rate_limit_retry_seconds' => (int) env('GROQ_RATE_LIMIT_RETRY_SECONDS', 300),
        'rewrite_max_tokens' => (int) env('GROQ_NEWS_REWRITE_MAX_TOKENS', 1400),
        'verification_max_tokens' => (int) env('GROQ_NEWS_VERIFICATION_MAX_TOKENS', 256),
        'qwen_max_tokens' => (int) env('GROQ_NEWS_QWEN_MAX_TOKENS', 900),
        'editorial_attempts' => (int) env('GROQ_NEWS_EDITORIAL_ATTEMPTS', 1),
        'ca_bundle' => env('GROQ_CA_BUNDLE', env('MARKET_DATA_CA_BUNDLE')),
    ],

    'nvidia' => [
        'api_key' => env('NVIDIA_API_KEY'),
        'model' => env('NVIDIA_NEWS_MODEL', 'nvidia/nemotron-3.5-lightning-30b-a3b'),
        'fallback_models' => env('NVIDIA_NEWS_FALLBACK_MODELS', 'nvidia/nemotron-3.5-super-vl-120b-a12b,nvidia/nemotron-3.5-bolt-e4b'),
        'verification_models' => env('NVIDIA_NEWS_VERIFICATION_MODELS', 'nvidia/nemotron-3.5-lightning-30b-a3b,nvidia/nemotron-3.5-super-vl-120b-a12b'),
        'strict_json_models' => env('NVIDIA_NEWS_STRICT_JSON_MODELS', ''),
        'model_strategy' => env('NVIDIA_NEWS_MODEL_STRATEGY', 'primary'),
        'endpoint' => env('NVIDIA_API_ENDPOINT', 'https://integrate.api.nvidia.com/v1/chat/completions'),
        'image_endpoint' => env('NVIDIA_NEWS_IMAGE_ENDPOINT', 'https://ai.api.nvidia.com/v1/genai/black-forest-labs/flux-3-image-klein'),
        'image_model' => env('NVIDIA_NEWS_IMAGE_MODEL', 'black-forest-labs/flux-3-image-klein'),
        'image_timeout' => (int) env('NVIDIA_NEWS_IMAGE_TIMEOUT', 90),
        'temperature' => (float) env('NVIDIA_NEWS_TEMPERATURE', 0.1),
        'timeout' => (int) env('NVIDIA_API_TIMEOUT', 45),
        'retry_attempts' => (int) env('NVIDIA_RETRY_ATTEMPTS', 4),
        'retry_initial_delay_ms' => (int) env('NVIDIA_RETRY_INITIAL_DELAY_MS', 1000),
        'retry_max_delay_ms' => (int) env('NVIDIA_RETRY_MAX_DELAY_MS', 8000),
        'retry_jitter_ms' => (int) env('NVIDIA_RETRY_JITTER_MS', 250),
        'rate_limit_retry_seconds' => (int) env('NVIDIA_RATE_LIMIT_RETRY_SECONDS', 300),
        'rewrite_max_tokens' => (int) env('NVIDIA_NEWS_REWRITE_MAX_TOKENS', 4096),
        'verification_max_tokens' => (int) env('NVIDIA_NEWS_VERIFICATION_MAX_TOKENS', 2048),
        'qwen_max_tokens' => (int) env('NVIDIA_NEWS_QWEN_MAX_TOKENS', 1200),
        'editorial_attempts' => (int) env('NVIDIA_NEWS_EDITORIAL_ATTEMPTS', 2),
        'processing_timeout_minutes' => (int) env('NVIDIA_NEWS_PROCESSING_TIMEOUT_MINUTES', 30),
        'ca_bundle' => env('NVIDIA_CA_BUNDLE', env('MARKET_DATA_CA_BUNDLE')),
    ],

    'subscriptions' => [
        // Gateway checkout remains optional while direct activation is in use.
        'purchases_enabled' => filter_var(env('SUBSCRIPTION_PURCHASES_ENABLED', false), FILTER_VALIDATE_BOOL),
        'temporary_checkout_enabled' => filter_var(env('SUBSCRIPTION_TEMPORARY_CHECKOUT_ENABLED', true), FILTER_VALIDATE_BOOL),
    ],

];
