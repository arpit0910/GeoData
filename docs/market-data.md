# Latest equity quotes

For the public AMC directory and locally saved favicons, see [AMC list API](amc-api.md) (`GET /api/v1/market/amcs`). The website documentation includes the endpoint at `/docs#amc-list`.

`market:sync-upstox-quotes` reads every active mapped record from `equities`,
selects the NSE Upstox instrument key when available (otherwise BSE), and saves
one latest snapshot per ISIN in `equity_quotes`. Every run processes the full
eligible stock universe. It splits that universe into requests of up to 500
instruments because 500 is the Upstox full-quote API per-request limit. The
existing daily `equity_prices` history is separate.

## Setup

Set `UPSTOX_CLIENT_ID`, `UPSTOX_CLIENT_SECRET`, and a long random
`UPSTOX_NOTIFIER_SECRET` in the deployment environment. Configure this URL as
the app's Notifier Webhook Endpoint in Upstox Developer Apps:

`https://your-domain.example/api/v1/integrations/market-data/upstox-token/{UPSTOX_NOTIFIER_SECRET}`

For this read-only market-data application, prefer an Upstox Analytics Token in
`UPSTOX_ANALYTICS_TOKEN`. Upstox documents it as valid for one year, so it avoids
the standard token's daily approval cycle. `UPSTOX_ACCESS_TOKEN` remains a
fallback for initial setup.

The semi-automated notifier flow keeps exactly one encrypted
`upstox_access_tokens` row per client and updates that row in place on renewal.
The provider's `expires_at` is respected, and a replacement is requested only
after expiry or an HTTP 401. Upstox requires the account holder to approve that
request before the notifier updates the existing row. Never commit credentials.
If configuration is cached, rebuild it after updating the environment. If PHP reports cURL error 60, set
`MARKET_DATA_CA_BUNDLE` to a trusted CA bundle. TLS verification stays enabled.

`market:ensure-upstox-token` runs daily at 03:35 IST, after the daily token
expires. It requests a replacement and the Upstox account holder approves the
request in the Upstox app or website; the notifier stores the approved token.
An HTTP 401 also requests a replacement immediately.

### List equities

```http
GET /api/v1/equities?page=1
Authorization: Bearer YOUR_TOKEN_HERE
```

The Stocks & Mutual Funds subscription API returns all equity rows, with all
public equity fields and 100 records per page. Provider identifiers and sync
internals remain hidden. Optional `industry`, `market_cap`, and `symbol`
parameters filter the list.

### News rewriting workflow

Market News optionally checks thumbnails for visible "Upstox" text using local
Tesseract OCR with English language data. Set `MARKET_NEWS_TESSERACT` when the
executable is outside the system search path.

Thumbnail screening never blocks article fetching, rewriting, approval, or
publication. A detected match removes the image while keeping the story
publishable. If OCR is unavailable, the image cannot be downloaded or decoded,
or screening fails, the story proceeds without a thumbnail. Unchecked legacy
images are hidden until screened; their articles remain eligible for publication.

After deploying this change, run `php artisan market:check-news-thumbnails` to
clear older pending checks, then `php artisan market:rewrite-news --retry` to
process the existing editorial backlog. No new database migration is required.

Upstox news is stored as private source material. The scheduled
`market:rewrite-news` command asks Groq for a low-temperature, structured
rewrite and stores it on the same `market_news` record. An administrator reviews
and approves a successfully verified draft before it is published. Only drafts
that pass all deterministic and semantic checks enter the ready-for-review
queue. Source copy, incomplete rewrites, and rejected rewrites remain private.

Before rewriting, the editor fetches the trusted Upstox article page and stores
its JSON-LD `articleBody` as private source content. Groq receives this full
body instead of the short API teaser and must return a concise headline plus an
exact number of individually required paragraph fields. The prompt calculates
and states both the total article target and a word range for every paragraph;
Groq's strict schema prevents a one-paragraph response when several paragraphs
are required. The application enforces proportional article
length, paragraph count, headline length, prohibited process language, and exact
preservation of numerical facts, and also rejects individually thin paragraphs.
A separate zero-temperature verification pass
rejects changed intent, omitted material facts, unsupported additions, changed
causality or uncertainty, attribution shifts, and tone changes. Temporary Groq
capacity failures are retried and can fall back through
`GROQ_NEWS_FALLBACK_MODELS`.

By default, `GROQ_NEWS_MODEL_STRATEGY=round_robin` rotates both rewriting and
verification calls across the primary model and every configured fallback.
Each call still retains the complete model list as its failover chain, starting
with that call's selected model. Set the strategy to `primary` to always try
`GROQ_NEWS_MODEL` first and use the other models only after a failure. Requests
are adjusted for model-family differences, such as Groq reasoning controls.
The rewrite pool may include any suitable Groq text model. Models listed in
`GROQ_NEWS_STRICT_JSON_MODELS` use strict JSON Schema; other configured models
automatically use JSON Object Mode with an explicit required-field contract and
must still pass every local and semantic check. `GROQ_NEWS_VERIFICATION_MODELS`
can keep smaller draft models out of the final fact-check pass. The supplied
production example uses six models for drafting and five stronger models for
verification. Models unavailable to the current Groq account are skipped by
the normal fallback chain.
When a model returns HTTP 429, its provider retry window is stored as a model
cooldown and the next available model is tried immediately. If the entire pool
is rate-limited, the story remains pending with `rewrite_retry_at` instead of
being marked failed. The scheduler skips it until that time and then retries it
automatically. Bulk generation stops at the first pool-wide quota limit so it
does not repeat the same rejected request for every selected story.
Verification responses are capped by `GROQ_NEWS_VERIFICATION_MAX_TOKENS` because
the verdict is a small JSON object. Article generation uses
`GROQ_NEWS_REWRITE_MAX_TOKENS`; Qwen calls are additionally capped by
`GROQ_NEWS_QWEN_MAX_TOKENS` so an on-demand account's lower output-tokens-per-
minute allowance is not exceeded merely by the request's expected output size.

When Groq returns a draft that fails an editorial check, the application sends
the rejected draft and the exact validation failure back to Groq for correction.
It makes up to `GROQ_NEWS_EDITORIAL_ATTEMPTS` attempts (three by default) and
only marks the article ready after every check passes. In the admin news list,
select individual rows or the page-level checkbox and use **Generate Selected**
to regenerate up to 25 stories in one request. Each failed story keeps its
specific error so it can be reviewed or retried without losing the trusted
source content. The requested article length is treated as a generation target;
the hard check allows a 10% margin so a complete, verified article is not
rejected solely because Groq finishes a few words below that target.

The Upstox news synchronizer requests the maximum 100 records per page and
follows every reported page (up to Upstox's 100-page limit) for each batch of
30 instrument keys. Normal runs are bounded by `UPSTOX_NEWS_MAX_BATCHES`
(20 by default) and retain a cache-backed equity cursor, so consecutive hourly
runs rotate through the eligible EQ, BE, SM, and BZ stock universe instead of
requesting every mapped bond and equity every hour. Duplicate article URLs in
the same run are stored once, and the command reports created, updated,
unchanged, and duplicate counts separately. It validates returned pagination,
retries temporary connection, rate-limit, and server failures, and fails fast
when authorization is unavailable. Upstox only exposes news from the most
recent seven days, so the rotating sync persists that rolling window over time.

Use `--reset-cursor` to restart a full rotation, `--max-batches=N` to override
the per-run request budget, or `--isin=...` for a targeted fetch.

### Corporate-action synchronization

`market:sync-upstox-events` fetches the complete corporate-action response for
each active equity ISIN and stores every returned type, including dividends,
bonus issues, stock splits, rights issues, and other events. It does not require
an NSE instrument key because the provider endpoint is ISIN-based.

Normal runs select the companies with the oldest (or no) sync attempt first.
Each company retains its last attempted time, last successful time, and latest
error, so an empty successful response is distinguishable from a provider
failure. Temporary connection, rate-limit, and server errors are retried three
times and still produce a non-zero command exit status if they remain broken.
The scheduler processes 200 companies every ten minutes from 07:00 through
22:59 Asia/Kolkata, providing deterministic daily coverage instead of random
sampling.

After deploying the migration, run a complete initial backfill once:

```sh
php artisan migrate --force
php artisan market:sync-upstox-events --all --delay=200
```

For a targeted repair, use `--isin=INE002A01018`; for a smaller rotating batch,
use `--limit=100`. Keep the server's once-per-minute `schedule:run` cron enabled
for ongoing synchronization.

Administrators can monitor stored events, company coverage, last attempts,
failures, and manually synchronize either a specific ISIN or the next rotating
batch at `/admin/corporate-actions`. Each event also has an admin detail view.

Set `GROQ_API_KEY` in the deployment environment. Optional settings are
`GROQ_NEWS_MODEL`, `GROQ_NEWS_FALLBACK_MODELS`,
`GROQ_NEWS_VERIFICATION_MODELS`, `GROQ_NEWS_STRICT_JSON_MODELS`,
`GROQ_NEWS_MODEL_STRATEGY`, `GROQ_NEWS_TEMPERATURE`,
`GROQ_NEWS_EDITORIAL_ATTEMPTS`, and
`GROQ_API_TIMEOUT`. `GROQ_RATE_LIMIT_RETRY_SECONDS` is the fallback cooldown
when Groq does not provide a `Retry-After` value. Output ceilings can be tuned
with `GROQ_NEWS_REWRITE_MAX_TOKENS`, `GROQ_NEWS_VERIFICATION_MAX_TOKENS`, and
`GROQ_NEWS_QWEN_MAX_TOKENS`. After
changing environment values on a cached deployment, run `php artisan config:cache`.
If PHP has no trusted system CA store, point `GROQ_CA_BUNDLE` to a trusted PEM
bundle; TLS verification remains enabled.

Manual processing and retry commands:

```sh
php artisan market:rewrite-news --limit=20
php artisan market:rewrite-news --retry --limit=20
```

```sh
php artisan migrate --force
php artisan equities:sync-upstox-instruments /secure/path/complete.json
php artisan market:sync-upstox-quotes --isin=INE002A01018
```

The equity master must contain active equities and Upstox instrument keys
before fetching. A normal run processes all mapped equities:
`php artisan market:sync-upstox-quotes`. Use `--batch-size=100` only when a
smaller per-request batch is needed; it does not limit the total stocks synced.

## Scheduler

The Laravel schedule runs every 5 minutes on weekdays from 09:15 through 16:00
Asia/Kolkata. Each scheduled run processes all mapped stocks in batches of 500,
prevents overlapping runs, runs in the background, and records success/failure
in the existing cron logs. If one provider batch fails, later batches are still
attempted and the command returns a failure status for the partial cycle.
Holidays may return the previous session's quote.

After the 18:00 EOD quote snapshot, `equities:sync --force` runs at 19:00 to
replace partial quote-only rows with the complete NSE/BSE bhavcopy fields and
calculate equity returns. The force flag is required because the earlier
snapshot has already created the day's `equity_prices` rows.

Mutual-fund NAVs and returns are synchronized together by
`mf:sync-and-calculate` at 21:30 and retried at 23:30. The independent 06:10
Upstox fallback and 06:45 recent-date backfill remain available for delayed or
missed provider data.

On Linux, add this crontab entry (replace the deployment path):

```cron
* * * * * cd /path/to/GeoData && php artisan schedule:run >> storage/logs/scheduler.log 2>&1
```

On this Windows/XAMPP workstation, create a Task Scheduler task repeating
every minute, with program `D:\xampp\php\php.exe`, arguments
`artisan schedule:run`, and Start in `D:\xampp\htdocs\GeoData`.
Use an account with access to the project/database and select “Do not start
a new instance” if already running. The Laravel scheduler starts all the
project's scheduled jobs. Do not add a duplicate task if already configured.

## API

`GET /api/v1/market/equity/INE002A01018` returns the saved preferred-exchange
quote without calling Upstox. Invalid ISIN format returns 422; no saved quotes
returns 404. Each quote includes `isin`, `exchange`, `symbol`, `price`,
`previous_close`, `d`, `dp`, `currency`, `quoted_at`, `fetched_at`,
`age_seconds`, and `is_stale` (quote older than 900 seconds).

Times are stored in UTC. Provider failures retain the previous snapshot;
older provider timestamps cannot overwrite newer saved quotes. Broadcast
failures do not undo database saves. The command returns a failure exit code
for failed quotes, unmatched requested symbols/ISINs, or an empty universe.

Upstox V3 full market quotes are the scheduled equity source. Quote time and
fetch time are distinct. Provider instrument tokens are removed before quote
payloads are stored or broadcast and are not returned by public APIs.

### Live indices and stock comparison

The daily Upstox instrument-master sync also maps `NSE_INDEX` and `BSE_INDEX`
instruments. During market hours, `market:sync-upstox-index-quotes` refreshes
one live row per index every minute in `index_quotes`. At 18:05 IST a final full
quote is upserted into the same index/date row in `indices_prices`. The 19:15
official exchange import runs with `--force` and enriches that row with complete
OHLC, turnover, valuation, overview, holdings, and calculated returns.

`GET /api/v1/equity/{isin}/compare-index?index_code=NIFTY_50&period=1y`
compares a stock with an index. Supported periods are `1m`, `3m`, `6m`, `1y`,
`3y`, and `5y`. Results are normalized to 0% on the first shared trading date
and include stock return, index return, and relative outperformance for every
date available in both histories. Live stock and index snapshots are returned
separately when available. Current live-first index prices are displayed on the
main `/market` page.
The existing `GET /api/v1/indices/snapshot` endpoint now overlays these live
prices and marks each row with `source: live`; it falls back to EOD data when a
live quote is unavailable.

### IPO and institutional activity

`market:sync-upstox-insights` runs daily at 20:15 IST and stores public IPO
listings/details plus daily and monthly FII/DII activity. It does not access IPO
applications or other account-specific portfolio data.

- `GET /api/v1/market/ipos` supports `status`, `issue_type`, `search`, and
  `per_page`, returning core IPO metadata alongside `daily_start_time`,
  `daily_end_time`, `face_value`, `tick_size`, `lot_size`, `minimum_quantity`,
  `cut_off_price`, `listing_price`, `listing_exchange`, `listing_date`,
  `rhp_url`, `drhp_url`, `timeline`, `registrar`, and `subscription`.
- `GET /api/v1/market/ipos/{slug}` returns all fields from
  `GET /api/v1/market/ipos` plus the full sanitized `details` payload (including
  `stock_details` with company `about`, `icon`, `latest_price`, and `returns`
  when `status` is `listed`, without daily price history).
- `GET /api/v1/market/institutional-activity` supports `investor_type` (`fii` or
  `dii`), `data_type`, `interval` (`1D` or `1M`), `from`, `to`, and `per_page`.

### Stock nudges

Stock and mutual-fund detail endpoints accept an optional `date=YYYY-MM-DD`
query parameter:

- `GET /api/v1/equity/{isin}` returns the stock price row for that exact trading
  date, or the latest available row when `date` is omitted. Its `price_history`
  field contains four calendar months of daily EOD OHLCV rows ending on the
  returned date, ordered from oldest to newest.
- `GET /api/v1/mf/details/{isin}` returns the NAV and precomputed returns for
  that exact NAV date, or the latest available row when `date` is omitted.

An invalid date returns `422`; a valid date without data for that instrument
returns `404`.

Examples:

```text
GET /api/v1/equity/INE002A01018?date=2026-10-12
GET /api/v1/mf/details/INF109K01VQ0?date=2026-10-07
```

The stock and mutual-fund subscription exposes these nudge endpoints:

- `GET /api/v1/nudges/isin/{isin}` returns every nudge for one ISIN in a single
  `data` array. By default it includes nudges created during the last seven
  calendar days in Asia/Kolkata, including today. Each item includes `created_at`.
  An optional `date=YYYY-MM-DD` filters by creation date; `per_page` is ignored.
- `GET /api/v1/nudges/index/{index_code}` returns index and benchmark-comparison nudges.
- `GET /api/v1/stock/nudges` returns stock and index nudges from the last seven calendar days.
  `GET /api/v1/nudges/fresh` remains available as a backward-compatible alias.
- `GET /api/v1/nudges/category/{category}` returns related nudges. Supported
  categories are `growth` (daily gains and record highs), `fall` (daily drops
  and record lows), `volume` (volume spikes), and `comparison` (stock/index
  outperformance or underperformance against Nifty 50 and sector benchmarks).

- `GET /api/v1/mf/nudges` returns mutual-fund NAV nudges. It supports optional
  `isin`, `category=growth|fall`, `date`, and `per_page` filters. MF nudges are
  generated once after the daily NAV sync and returns calculation; they never
  include Nifty or other index comparisons.

Paginated nudge endpoints accept `date=YYYY-MM-DD` and `per_page` (default 25,
maximum 100). When `date` is omitted, they return the current seven-calendar-day
window and expose `date_from` and `date_to` in the response. The ISIN endpoint
returns all matching rows and ignores `per_page`.

```text
GET /api/v1/stock/nudges?date=2026-10-12&per_page=25
GET /api/v1/nudges/isin/INE002A01018
GET /api/v1/nudges/index/NIFTY_50?date=2026-10-12&per_page=25
GET /api/v1/nudges/category/growth?date=2026-10-12&per_page=25
GET /api/v1/mf/nudges?isin=INF109K01VQ0&per_page=25
```

The downloadable Postman collection exposes `marketDate`; leave it blank for
latest data or set it once to run all date-aware detail and nudge requests for
the same date.

The same scheduled generation now evaluates live and EOD index quotes for daily
moves, one-month/52-week records, and EOD volume spikes. Index nudges have
`index_code` set and `isin`/`equity_id` null. Fetch one index with
`GET /api/v1/nudges/index/{index_code}`; fresh and category feeds include both
stocks and indices and expose `instrument_type` as `stock` or `index`.

Market nudges inspect every available stock at 09:15, 12:15, and 15:15 IST on
weekdays. NSE data is authoritative when both exchanges are available; BSE is
used only for BSE-only stocks. Daily-move and benchmark-relative nudges use a
5% default threshold.

Index constituents come from the official exchange downloads used by
`indices:sync`, not from Upstox. When those files omit actual index allocation,
the stored percentage is an equal-weight estimate marked by
`weightage_is_estimate: true`; `/indices/holdings` reports its basis in
`weightage_basis`.

### Equity instrument metadata

The daily `equities:sync-upstox-instruments` job refreshes public instrument
metadata such as company/short name, exchange symbols, security type, series,
market lot, quantity multiplier, MTF and CAS eligibility, intraday margin and
leverage, tick sizes, and freeze quantities. These fields are returned by the
equity list/detail APIs and the market stock listing. Provider instrument keys,
exchange tokens, raw provider payloads, and provider synchronization timestamps
remain internal and are shown only to administrators.

### Mutual-fund NAV resilience

`sync:mf-daily` uses the official AMFI daily feed as its primary source. If that
feed is unavailable, invalid, or does not provide adequate current-day coverage,
the command automatically imports matching daily NAV rates from the Upstox
mutual-fund instrument file. The same `mutual_fund_prices` records power the
public `/api/v1/mf/*` and `/api/v1/market/mutual-funds` responses and the admin
mutual-fund screens, so the latest `nav` and `nav_date` are consistent everywhere.

The API identifies the primary and fallback feeds at response level. It does not
claim a per-row source because AMFI and Upstox values are upserted into the same
canonical NAV record.

## Verification

```sh
php vendor/phpunit/phpunit/phpunit tests/Feature/Api/MarketDataTest.php
php vendor/phpunit/phpunit/phpunit tests/Feature/Api/UpstoxQuoteSyncTest.php
php artisan schedule:list
```

## Global instruments and company fundamentals

The global instrument master and complete company-fundamentals responses are stored internally in
`global_instruments` and `company_fundamentals`. Internal source identifiers and source payloads are
never returned through customer APIs.

Both endpoints require a SetuGeo bearer token, an active subscription with the Stocks & Mutual Funds
API entitlement, and one API credit per request.

### List global instruments

```http
GET /api/v1/market/global-instruments
Authorization: Bearer YOUR_TOKEN_HERE
```

Optional query parameters:

- `search`: name, trading symbol, or country search.
- `segment`: exact segment filter.
- `country`: exact country filter.
- `instrument_type`: exact instrument type filter.
- `page`: result page, starting at 1.
- `per_page`: 1–100 records; defaults to 25.

The response contains active instruments, trading hours, synchronization time, and standard pagination.

### Get complete company fundamentals

```http
GET /api/v1/market/company-fundamentals/INE002A01018
Authorization: Bearer YOUR_TOKEN_HERE
```

Optional query parameters:

- `dataset`: one or more comma-separated datasets. Supported values are `profile`, `balance_sheet`,
  `cash_flow`, `income_statement`, `share_holdings`, `key_ratios`, `corporate_actions`, and `competitors`.
- `statement_type`: for example, `consolidated` or `standalone`.
- `time_period`: for example, `yearly` or `quarterly`.

Omit all filters to return every stored dataset for the ISIN. Invalid ISINs and unsupported dataset
names return HTTP 422; a company without stored fundamentals returns HTTP 404.

### Internal synchronization

```bash
php artisan market:sync-global-instruments
php artisan market:sync-company-fundamentals --limit=25 --delay=250
```

Use `--isin=INE002A01018` for a specific company, `--dataset=key_ratios` to limit the dataset,
`--stale-days=30` for older snapshots, or `--all` for an intentionally unbounded fundamentals run.
The scheduled job processes 25 companies per day, prioritizing companies that have never been synced
and then the oldest snapshots.
