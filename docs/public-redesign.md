# SetuGeo public release and verification

The implementation is based on e5152dc. See [design system](../DESIGN.md), [route inventory](public-routes.md) and [changed files](public-files.md). The local SetuGeo-responsive-QA.zip contains screenshots, URL results, width and accessibility measurements, Lighthouse summaries and test output. Keep this archive out of the web root.

## What changed

- The homepage, four solution pages, navigation and footer lead into sales enquiries, API examples and existing plans. Product-specific pricing is computed by PublicPlanCatalog. Existing billing cycles, feature checks, payments, account provisioning and quota enforcement remain in place.
- Anonymous examples use labelled local response excerpts. Changing inputs and copying code never sends a paid request or embeds a credential. RC verification and challan lookup are planned. The interest form goes to the pending website enquiry queue. There is no vehicle endpoint, offer or release date.
- Contact retains POST /contact. The subject carries product or plan context. Optional company, estimated calls and topic are stored with the message. CSRF, input validation, an empty honeypot and a limit of eight submissions per minute protect the form.
- Shared styling extends to pricing, documentation, markets, technology articles, company, contact, FAQ, status, legal, errors and authentication. The three legacy landing URLs use the homepage with noindex and a canonical home URL. The original logo hash matches the inventory.
- The market preview reads existing quotes and closes and caches them for 30 seconds per environment. Missing points do not generate a line. The index detail chart uses up to 30 existing sessions. No changes to ingestion, API routes, credits, payment rules, account guards or database schema. No analytics provider was found or added.

## Browser and accessibility results

- Chrome via Playwright checked 37 variants at 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440 and 1920 CSS pixels. No document overflow or unexpected console or network errors. The missing-page probe deliberately returned 404. Each variant has captures at 390, 768 and 1440. Long docs, directory, nudge and news listing captures use the first viewport. A static full-page capture shows only one active sticky scene.
- 220 internal destinations across 150 URLs passed HTTP and fragment checks. The archive's links.json records destination, HTTP status after redirects and fragment validity. External profiles, authenticated transactions and outbound news sources were outside this crawl.
- Pixel 7 Chromium and iPhone 13 WebKit emulation exercised the mobile menu, product navigation, request examples, language switch, annual selection, sales handoff, docs search, vehicle interest and guest checkout entry. Desktop checks covered Escape, example selection, sticky scene changes, history range and keyboard controls. Width sweeps used reduced motion. No physical device or native Safari testing.
- axe-core found no violations in the WCAG 2.0/2.1 A and AA rules run on home, pricing, PIN lookup, RC interest, contact, login, docs, market overview and technology news at desktop width. Automated coverage does not establish conformance. Manual screen reader testing remains outstanding.
- The database lacked complete local quote history and several detail records. Four render-only fixtures cover the index, fundamental, market article and profile completion templates. The technology article used a local published record. Live exchange updates, production SMS/email, external login providers and real payments were not exercised.

## Mobile Lighthouse

Local headless Chrome with mobile simulation on the Laravel development server. Values are synthetic and can vary between runs.

|Page|Performance|Accessibility|Best practices|SEO|LCP|CLS|Blocking time|
|---|---:|---:|---:|---:|---:|---:|---:|
|Homepage|93|100|100|100|3.1 s|0|10 ms|
|Pricing|98|100|100|100|2.3 s|0|0 ms|

The homepage hero image was the largest paint and exceeded the 2.5 s target. The development server lacked text compression and long-lived asset caching. Check Brotli or gzip, versioned asset caching and image delivery on staging, then retest. Field INP needs real visits. Total blocking time is a separate lab metric.

## Regression

115 tests and 685 assertions passed using SQLite in memory with an isolated array cache. A previous file-cache run picked up development quotes and a repeated admin test encountered stale throttle state. Production rate limits remain in place. Run in a separate test checkout with no cached production configuration.

```sh
CACHE_DRIVER=array php vendor/bin/phpunit --filter 'TechnologyNewsRewriteTest|RazorpayWebhookTest|PublicRedesignTest|PublicCatalogTest|SolutionsTest|PublicPagesTest|SeoIndexingTest|AuthFlowTest|DashboardSecurityTest|MarketPagesTest|MarketInsightsPagesTest|SubscriptionFeatureAccessTest'
```

## Dependencies and build

Tailwind CSS 3.4.17 generates local Blade utilities. Alpine.js 3.17.6 supplies menu state and existing interactions. Font Awesome Free 6.4.0 provides local icons, with a small mask subset on marketing routes. These development dependencies replace public runtime CDN dependencies on shared layouts. The standalone tracker retains its existing realtime dependencies. Inter and the SetuGeo logo are existing assets. New WebP artwork is illustrative. Playwright, axe-core and Lighthouse were local QA tools only.

Use Composer dependencies before compiling so Laravel's pagination template is available. Install project development dependencies with npm install and run npm run build:public. Include generated public/assets/vendor files in the release. No Node runtime is needed on cPanel with the built files. The project Mix commands remain unchanged.

## Release and rollback

1. Review git status, git diff and git diff --cached. Include all intended files from public-files.md, especially untracked files and later changes to staged paths. Review the assembled release in staging first.
2. Record the actual deployed git rev-parse HEAD, PHP version and server settings. Back up the current release, .env, public/.htaccess and persistent storage outside the document root. Inspect git diff HEAD -- public/.htaccess on cPanel. Preserve panel-generated PHP handlers and rewrite directives.
3. Prefer a clean sibling checkout at the reviewed release commit. Merge host-only directives into that copy and check the web root points to public. If updating in place, after backing up, stash only public/.htaccess with git stash push -m "cPanel overrides" -- public/.htaccess, then git pull --ff-only. Compare the new file against the backup and merge host rules manually before enabling traffic. Keep the backup and stash until verified. Stop on other conflicts.
4. Restore the environment and shared storage links, verify writable storage and bootstrap/cache, run composer install --no-dev --prefer-dist --optimize-autoloader, then php artisan config:clear, php artisan route:clear, php artisan view:clear and php artisan view:cache. Restore the host's usual config caching if applicable. This redesign requires no migrations or seeders.
5. Verify APP_URL, HTTPS, database, configured payment mode and feed availability. Check home, products, pricing, docs, the enquiry queue, guest sign-in, market timestamps, news, sitemap and a missing URL. Confirm correct media types and no asset 404s. Switch traffic only after approval.
6. For rollback, point the site back to the saved release or restore its files with the matching vendor and public assets. Restore the backed-up host directives and environment, retain current persistent data, rebuild the previous Laravel caches and repeat smoke checks. Avoid resetting server changes or clearing shared application data.

