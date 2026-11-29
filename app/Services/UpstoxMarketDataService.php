<?php

namespace App\Services;

use App\Support\TlsCaBundle;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class UpstoxMarketDataService
{
    public const MAX_INSTRUMENTS = 500;
    public const MAX_NEWS_INSTRUMENTS = 30;
    public const NEWS_PAGE_SIZE = 100;
    public const MAX_NEWS_PAGES = 100;

    public function __construct(private readonly UpstoxTokenManager $tokens)
    {
    }

    /**
     * Fetch LTP snapshots for requested instrument keys.
     *
     * @param array<int, string> $instrumentKeys
     * @return array<string, array<string, mixed>> keyed by instrument key
     */
    public function ltp(array $instrumentKeys): array
    {
        $instrumentKeys = $this->cleanInstrumentKeys($instrumentKeys);

        if ($instrumentKeys === []) {
            return [];
        }
        if (count($instrumentKeys) > self::MAX_INSTRUMENTS) {
            throw new RuntimeException('Upstox accepts at most 500 instrument keys per LTP request.');
        }

        $token = $this->token();
        $verify = TlsCaBundle::resolve(config('market_data.ca_bundle'));

        $response = Http::acceptJson()
            ->withToken($token)
            ->withOptions(['verify' => $verify])
            ->connectTimeout(10)
            ->timeout(45)
            ->get(config('market_data.upstox.ltp_url', 'https://api.upstox.com/v3/market-quote/ltp'), [
                'instrument_key' => implode(',', $instrumentKeys),
            ]);

        if (!$response->successful()) {
            throw new RuntimeException($this->errorMessage($response));
        }

        $body = $response->json();
        if (($body['status'] ?? null) !== 'success' || !is_array($body['data'] ?? null)) {
            throw new RuntimeException('Upstox returned an invalid LTP response.');
        }

        $quotes = [];

        foreach ($body['data'] as $key => $item) {
            if (!is_array($item)) {
                continue;
            }

            $instrumentKey = trim((string) ($item['instrument_token'] ?? ''));
            if ($instrumentKey === '') {
                // If instrument_token is not in item, check key format like "NSE_EQ:RELIANCE"
                $instrumentKey = str_replace(':', '|', $key);
            }

            $price = $this->number($item['last_price'] ?? null);
            if ($price === null) {
                continue;
            }

            $previousClose = $this->number($item['cp'] ?? null);
            $change = null;
            $changePercent = null;

            if ($previousClose !== null && $previousClose > 0) {
                $change = round($price - $previousClose, 4);
                $changePercent = round(($change / $previousClose) * 100, 4);
            }

            // Extract symbol from key e.g. "NSE_EQ:RELIANCE"
            $symbol = '';
            if (str_contains($key, ':')) {
                $parts = explode(':', $key, 2);
                $symbol = $parts[1] ?? '';
            }

            // The provider key is only needed to match the response to the
            // requested instrument and should not be persisted in snapshots.
            unset($item['instrument_token']);

            $quotes[$instrumentKey] = [
                'symbol' => $symbol,
                'price' => $price,
                'previous_close' => $previousClose,
                'd' => $change,
                'dp' => $changePercent,
                'volume' => $item['volume'] ?? null,
                'last_quantity' => $item['ltq'] ?? null,
                'currency' => 'INR',
                'exchange' => str_starts_with($instrumentKey, 'BSE_') ? 'BSE' : 'NSE',
                'fetched_at' => now()->utc()->toIso8601String(),
                'quoted_at' => now()->utc()->toIso8601String(),
                'source' => 'live',
                'provider' => 'upstox',
                'market_data' => $item,
            ];
        }

        return $quotes;
    }

    /**
     * Fetch a single full-quote snapshot for each requested instrument key.
     *
     * @param array<int, string> $instrumentKeys
     * @return array<string, array<string, mixed>> keyed by instrument key
     */
    public function quotes(array $instrumentKeys): array
    {
        $instrumentKeys = $this->cleanInstrumentKeys($instrumentKeys);

        if ($instrumentKeys === []) {
            return [];
        }
        if (count($instrumentKeys) > self::MAX_INSTRUMENTS) {
            throw new RuntimeException('Upstox accepts at most 500 instrument keys per quote request.');
        }

        $token = $this->token();
        $verify = TlsCaBundle::resolve(config('market_data.ca_bundle'));

        $response = Http::acceptJson()
            ->withToken($token)
            ->withOptions(['verify' => $verify])
            ->connectTimeout(10)
            ->timeout(45)
            ->get(config('market_data.upstox.quote_url', 'https://api.upstox.com/v3/market-quote/quotes'), [
                'instrument_key' => implode(',', $instrumentKeys),
            ]);

        if (!$response->successful()) {
            throw new RuntimeException($this->errorMessage($response));
        }

        $body = $response->json();
        if (($body['status'] ?? null) !== 'success' || !is_array($body['data'] ?? null)) {
            throw new RuntimeException('Upstox returned an invalid full-quote response.');
        }

        $requested = array_fill_keys($instrumentKeys, true);
        $quotes = [];

        foreach ($body['data'] as $responseKey => $providerQuote) {
            if (!is_array($providerQuote)) {
                continue;
            }

            $instrumentKey = trim((string) ($providerQuote['instrument_token'] ?? ''));
            if ($instrumentKey === '' && is_string($responseKey)) {
                $instrumentKey = str_replace(':', '|', $responseKey);
            }
            if ($instrumentKey === '' || !isset($requested[$instrumentKey])) {
                continue;
            }

            $quote = $this->normalizeQuote($instrumentKey, $providerQuote);
            if ($quote !== null) {
                $quotes[$instrumentKey] = $quote;
            }
        }

        return $quotes;
    }

    /**
     * Fetch one company-fundamentals dataset for an ISIN.
     *
     * @param array<string, scalar> $query
     * @return array<string|int, mixed>
     */
    public function fundamentals(string $identifier, string $dataset, array $query = []): array
    {
        $identifier = trim($identifier);
        $allowed = [
            'profile',
            'balance-sheet',
            'cash-flow',
            'income-statement',
            'share-holdings',
            'key-ratios',
            'corporate-actions',
            'competitors',
        ];

        $validIdentifier = preg_match('/^[A-Z]{2}[A-Z0-9]{9}[0-9]$/', strtoupper($identifier)) === 1;
        if (!$validIdentifier) {
            throw new RuntimeException('A valid market identifier is required for fundamentals.');
        }
        if (!in_array($dataset, $allowed, true)) {
            throw new RuntimeException("Unsupported fundamentals dataset: {$dataset}.");
        }

        $baseUrl = rtrim(config('market_data.upstox.fundamentals_url', 'https://api.upstox.com/v2/fundamentals'), '/');
        $response = Http::acceptJson()
            ->withToken($this->token())
            ->withOptions(['verify' => TlsCaBundle::resolve(config('market_data.ca_bundle'))])
            ->connectTimeout(10)
            ->timeout(45)
            ->get($baseUrl.'/'.rawurlencode($identifier).'/'.$dataset, $query);

        if (!$response->successful()) {
            throw new RuntimeException($this->errorMessage($response));
        }

        $body = $response->json();
        if (($body['status'] ?? null) !== 'success' || !is_array($body['data'] ?? null)) {
            throw new RuntimeException('The fundamentals provider returned an invalid response.');
        }

        return $body['data'];
    }

    /** @return array{data: array<int, array<string, mixed>>, total_pages: int} */
    public function ipos(string $status, int $page = 1): array
    {
        if (!in_array($status, ['upcoming', 'open', 'closed', 'listed'], true)) {
            throw new RuntimeException("Unsupported IPO status: {$status}.");
        }

        $body = $this->getProviderJson(config('market_data.upstox.ipos_url'), [
            'status' => $status,
            'page_number' => max(1, $page),
            'records' => 30,
        ], 'IPO list');

        return [
            'data' => array_values($body['data']),
            'total_pages' => max(1, (int) data_get($body, 'meta_data.page.total_pages', 1)),
        ];
    }

    /** @return array<string, mixed> */
    public function ipoDetails(string $slug): array
    {
        $slug = trim($slug);
        if ($slug === '' || preg_match('/^[a-z0-9-]+$/', $slug) !== 1) {
            throw new RuntimeException('A valid IPO identifier is required.');
        }

        $body = $this->getProviderJson(
            rtrim(config('market_data.upstox.ipos_url'), '/').'/'.rawurlencode($slug),
            [],
            'IPO details'
        );

        return $body['data'];
    }

    /** @return array<string, array<int, array<string, mixed>>> */
    public function institutionalActivity(string $investorType, array $dataTypes, string $interval): array
    {
        $investorType = strtolower(trim($investorType));
        $allowedTypes = [
            'fii' => [
                'NSE_FO|INDEX_FUTURES', 'NSE_FO|STOCK_FUTURES',
                'NSE_FO|INDEX_OPTIONS', 'NSE_FO|STOCK_OPTIONS', 'NSE_EQ|CASH',
            ],
            'dii' => ['NSE_EQ|CASH'],
        ];

        if (!isset($allowedTypes[$investorType])) {
            throw new RuntimeException("Unsupported investor type: {$investorType}.");
        }
        if (!in_array($interval, ['1D', '1M'], true)) {
            throw new RuntimeException("Unsupported institutional activity interval: {$interval}.");
        }

        $dataTypes = array_values(array_unique(array_intersect($allowedTypes[$investorType], $dataTypes)));
        if ($dataTypes === []) {
            throw new RuntimeException("At least one valid {$investorType} data type is required.");
        }

        $body = $this->getProviderJson(config("market_data.upstox.{$investorType}_url"), [
            'data_type' => implode(',', $dataTypes),
            'interval' => $interval,
        ], strtoupper($investorType).' activity');

        return $body['data'];
    }

    /**
     * Fetch corporate actions (splits, bonuses, dividends, rights, etc.) for a company by ISIN.
     *
     * @return array<int, array<string, mixed>>
     */
    public function corporateActions(string $isin): array
    {
        $isin = strtoupper(trim($isin));
        if ($isin === '') {
            return [];
        }

        $token = $this->token();
        $verify = TlsCaBundle::resolve(config('market_data.ca_bundle'));
        $baseUrl = rtrim(config('market_data.upstox.corporate_actions_url', 'https://api.upstox.com/v2/fundamentals'), '/');
        $url = "{$baseUrl}/{$isin}/corporate-actions";

        $response = null;
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                $response = Http::acceptJson()
                    ->withToken($token)
                    ->withOptions(['verify' => $verify])
                    ->connectTimeout(10)
                    ->timeout(30)
                    ->get($url);
            } catch (ConnectionException $exception) {
                if ($attempt === 3) {
                    throw $exception;
                }
                usleep($attempt * 250000);
                continue;
            }

            if ($response->status() === 404) {
                return [];
            }
            if ($response->successful() || !in_array($response->status(), [429, 500, 502, 503, 504], true)) {
                break;
            }
            if ($attempt < 3) {
                usleep($attempt * 250000);
            }
        }

        if (!$response || !$response->successful()) {
            throw new RuntimeException($response
                ? $this->errorMessage($response)
                : 'Upstox corporate-actions request did not return a response.');
        }

        $body = $response->json();
        if (($body['status'] ?? null) !== 'success' || !is_array($body['data'] ?? null)) {
            throw new RuntimeException('Upstox returned an invalid corporate-actions response.');
        }

        $actions = [];
        foreach ($body['data'] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $name = trim((string) ($item['name'] ?? 'Corporate Action')) ?: 'Corporate Action';
            $normalizedType = $this->determineCorporateActionType($name, $item);

            $eventDetails = [];
            foreach (($item['event_details'] ?? []) as $detail) {
                if (is_array($detail) && isset($detail['name']) && array_key_exists('value', $detail)) {
                    $key = strtolower(preg_replace('/\s+/', ' ', trim((string) $detail['name'])));
                    $eventDetails[$key] = trim((string) $detail['value']);
                }
            }

            $announcementDate = $this->parseDate($eventDetails['announcement date'] ?? null);
            $exDate = $this->parseDate(
                $eventDetails['ex dividend date']
                    ?? $eventDetails['ex date']
                    ?? $eventDetails['ex-date']
                    ?? $eventDetails['effective date']
                    ?? (isset($item['expiry_date']) ? (string) $item['expiry_date'] : null)
            );
            $recordDate = $this->parseDate($eventDetails['record date'] ?? null);
            $amount = $this->number($item['amount'] ?? $eventDetails['amount'] ?? null);
            $ratio = $item['ratio'] ?? $eventDetails['ratio'] ?? null;
            $details = $eventDetails['details'] ?? null;

            $actions[] = [
                'isin' => $isin,
                'name' => mb_substr($name, 0, 255),
                'type' => $normalizedType,
                'expiry_date' => $exDate,
                'record_date' => $recordDate,
                'announcement_date' => $announcementDate,
                'amount' => $amount,
                'ratio' => $ratio !== null && trim((string) $ratio) !== ''
                    ? mb_substr(trim((string) $ratio), 0, 50)
                    : null,
                'details' => $details ?: ($ratio ? "Ratio: {$ratio}" : ($amount !== null ? "Amount: INR {$amount}" : $name)),
                'raw_data' => $item,
            ];
        }

        return $actions;
    }

    /**
     * Fetch market and stock news for given instrument keys.
     *
     * @param array<int, string> $instrumentKeys
     * @return array<int, array<string, mixed>>
     */
    public function news(array $instrumentKeys): array
    {
        $instrumentKeys = array_slice($this->cleanInstrumentKeys($instrumentKeys), 0, self::MAX_NEWS_INSTRUMENTS);
        if ($instrumentKeys === []) {
            return [];
        }

        $token = $this->token();
        $verify = TlsCaBundle::resolve(config('market_data.ca_bundle'));
        $url = config('market_data.upstox.news_url', 'https://api.upstox.com/v2/news');

        $articles = [];
        $pageNumber = 1;

        do {
            $body = $this->newsPage($url, $token, $verify, $instrumentKeys, $pageNumber);
            foreach ($body['data'] as $instrumentKey => $items) {
                if (!is_array($items)) {
                    continue;
                }

                $isin = null;
                if (str_contains($instrumentKey, '|')) {
                    $candidate = explode('|', $instrumentKey, 2)[1] ?? null;
                    $isin = is_string($candidate) && preg_match('/^[A-Z]{2}[A-Z0-9]{9}[0-9]$/', $candidate)
                        ? $candidate
                        : null;
                }

                foreach ($items as $item) {
                    if (!is_array($item) || empty($item['heading'])) {
                        continue;
                    }

                    $publishedAt = null;
                    if (!empty($item['published_time'])) {
                        // Stored as a naive DATETIME read back in the app timezone (IST).
                        $publishedAt = Carbon::createFromTimestampMsUTC((int) $item['published_time'])
                            ->setTimezone(config('app.timezone'))
                            ->toDateTimeString();
                    }

                    $articles[] = [
                        'isin' => $isin,
                        'instrument_key' => $instrumentKey,
                        'title' => trim((string) $item['heading']),
                        'summary' => isset($item['summary']) ? trim((string) $item['summary']) : null,
                        'thumbnail' => isset($item['thumbnail']) ? trim((string) $item['thumbnail']) : null,
                        'article_url' => isset($item['article_link']) ? trim((string) $item['article_link']) : null,
                        'source' => 'Upstox',
                        'published_at' => $publishedAt,
                        'raw_data' => $item,
                    ];
                }
            }

            $totalPages = (int) data_get($body, 'metadata.page.total_pages', 1);
            // A successful empty result can have zero pages. It is not a
            // failed batch and must not be placed back on the retry queue.
            $hasNewsItems = collect($body['data'])->contains(fn ($items) => is_array($items) && $items !== []);
            if ($totalPages === 0 && ! $hasNewsItems
                && (int) data_get($body, 'metadata.page.total_records', 0) === 0) {
                break;
            }
            $reportedPageNumber = (int) data_get($body, 'metadata.page.page_number', $pageNumber);
            if ($reportedPageNumber !== $pageNumber) {
                throw new RuntimeException('Upstox returned an unexpected news page number.');
            }
            if ($totalPages < 1 || $totalPages > self::MAX_NEWS_PAGES) {
                throw new RuntimeException("Upstox returned invalid news pagination metadata (total_pages={$totalPages}, page_number={$reportedPageNumber}).");
            }
            $pageNumber++;
        } while ($pageNumber <= $totalPages);

        return $articles;
    }

    /**
     * @param array<int, string> $instrumentKeys
     * @return array<string, mixed>
     */
    private function newsPage(string $url, string $token, mixed $verify, array $instrumentKeys, int $pageNumber): array
    {
        $response = null;
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                $response = Http::acceptJson()
                    ->withToken($token)
                    ->withOptions(['verify' => $verify])
                    ->connectTimeout(10)
                    ->timeout(30)
                    ->get($url, [
                        'category' => 'instrument_keys',
                        'instrument_keys' => implode(',', $instrumentKeys),
                        'page_number' => $pageNumber,
                        'page_size' => self::NEWS_PAGE_SIZE,
                    ]);
            } catch (ConnectionException $exception) {
                if ($attempt === 3) {
                    throw $exception;
                }
                usleep($attempt * 250000);
                continue;
            }

            if ($response->successful() || ! in_array($response->status(), [429, 500, 502, 503, 504], true)) {
                break;
            }
            if ($attempt < 3) {
                $retryAfter = $response->status() === 429
                    ? max(1, min(10, (int) $response->header('Retry-After')))
                    : 0;
                usleep(($retryAfter > 0 ? $retryAfter * 1000000 : $attempt * 250000));
            }
        }

        if (! $response || ! $response->successful()) {
            throw new RuntimeException($response
                ? $this->errorMessage($response)
                : 'Upstox news request did not return a response.');
        }

        $body = $response->json();
        if (($body['status'] ?? null) !== 'success' || ! is_array($body['data'] ?? null)) {
            throw new RuntimeException('Upstox returned an invalid news response.');
        }

        return $body;
    }

    /** @param array<string, mixed> $providerQuote */
    private function normalizeQuote(string $instrumentKey, array $providerQuote): ?array
    {
        $price = $this->number($providerQuote['last_price'] ?? null);
        if ($price === null) {
            return null;
        }

        $previousClose = $this->number($providerQuote['prev_close_price'] ?? data_get($providerQuote, 'ohlc.close'));
        $change = $this->number($providerQuote['net_change'] ?? null);
        if ($change === null && $previousClose !== null) {
            $change = round($price - $previousClose, 4);
        }
        $changePercent = $previousClose !== null && $previousClose != 0.0 && $change !== null
            ? round(($change / $previousClose) * 100, 4)
            : null;

        // Never persist the provider key in the public quote payload.
        unset($providerQuote['instrument_token']);

        return [
            'symbol' => trim((string) ($providerQuote['symbol'] ?? '')),
            'price' => $price,
            'previous_close' => $previousClose,
            'd' => $change,
            'dp' => $changePercent,
            'currency' => 'INR',
            'exchange' => str_starts_with($instrumentKey, 'BSE_') ? 'BSE' : 'NSE',
            'fetched_at' => now()->utc()->toIso8601String(),
            'quoted_at' => $this->quoteTime($providerQuote),
            'source' => 'live',
            'provider' => 'upstox',
            'market_data' => $providerQuote,
        ];
    }

    private function determineCorporateActionType(string $name, array $item): string
    {
        $upper = strtoupper($name.' '.(string) ($item['type'] ?? ''));
        if (str_contains($upper, 'SPLIT')) {
            return 'SPLIT';
        }
        if (str_contains($upper, 'BONUS')) {
            return 'BONUS';
        }
        if (str_contains($upper, 'DIVIDEND')) {
            return 'DIVIDEND';
        }
        if (str_contains($upper, 'RIGHTS')) {
            return 'RIGHTS';
        }
        return 'EVENT';
    }

    private function parseDate(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }
        try {
            return Carbon::parse($value)->format('Y-m-d');
        } catch (Throwable) {
            return null;
        }
    }

    private function token(): string
    {
        return $this->tokens->accessToken();
    }

    /**
     * @param array<int, string> $keys
     * @return array<int, string>
     */
    private function cleanInstrumentKeys(array $keys): array
    {
        return array_values(array_unique(array_filter(array_map(
            fn ($key) => trim((string) $key),
            $keys
        ))));
    }

    /** @param array<string, mixed> $quote */
    private function quoteTime(array $quote): string
    {
        $lastTradeTime = $quote['last_trade_time'] ?? null;
        if (is_numeric($lastTradeTime)) {
            return Carbon::createFromTimestampMsUTC((int) $lastTradeTime)->toIso8601String();
        }

        if (!empty($quote['timestamp'])) {
            return Carbon::parse($quote['timestamp'])->utc()->toIso8601String();
        }

        return now()->utc()->toIso8601String();
    }

    private function number(mixed $value): ?float
    {
        return is_numeric($value) && is_finite((float) $value)
            ? round((float) $value, 4)
            : null;
    }

    private function errorMessage(Response $response): string
    {
        if ($response->status() === 401) {
            try {
                $renewal = $this->tokens->handleUnauthorized();
                Log::channel('upstox')->warning('Upstox rejected the stored access token.', [
                    'renewal_requested' => $renewal['requested'],
                    'authorization_expires_at' => $renewal['authorization_expires_at']?->toIso8601String(),
                ]);
            } catch (Throwable $exception) {
                Log::channel('upstox')->error('Upstox token replacement could not be requested.', [
                    'message' => $exception->getMessage(),
                ]);
            }
        }

        $message = data_get($response->json(), 'errors.0.message')
            ?? data_get($response->json(), 'message');

        return 'Upstox request failed with HTTP '.$response->status().
            ($message ? ': '.$message : '.');
    }

    /** @return array{status: string, data: array, meta_data?: array} */
    private function getProviderJson(string $url, array $query, string $dataset): array
    {
        $response = Http::acceptJson()
            ->withToken($this->token())
            ->withOptions(['verify' => TlsCaBundle::resolve(config('market_data.ca_bundle'))])
            ->connectTimeout(10)
            ->timeout(45)
            ->get($url, $query);

        if (!$response->successful()) {
            throw new RuntimeException($this->errorMessage($response));
        }

        $body = $response->json();
        if (($body['status'] ?? null) !== 'success' || !is_array($body['data'] ?? null)) {
            throw new RuntimeException("Upstox returned an invalid {$dataset} response.");
        }

        return $body;
    }
}
