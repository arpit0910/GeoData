# SetuGeo NextGen integration

The approved split design runs in Laravel on port 8000. The [preview and skill record](README.md), [baseline](audit.md), [route inventory](routes.md) and [environment report](../codex-environment.md) accompany this local integration. The user requested continuation after the split preview. No production release occurred.

## Implementation inventory

- HomeController and app/Services/PublicExplorer.php supply named views with configured samples, dated public index and NAV excerpts cached for 60 seconds, and empty states. No API or scheduler changes. Examples run locally without credentials. The diagram is illustrative.
- resources/views/website includes home, solution, about and the assets, navigation, explorer, journey, fleet, market-nav and technology-news-nav partials. The live catalog replaces the preview price list so discounts, selection, monthly and annual plans, subscription state and checkout follow existing rules. Sales CTAs carry the product into contact. Vehicle interest uses the existing form.
- resources/views/layouts/public and auth/brand and auth/complete-profile use the shared visual system. The footer, docs, status, legal, editorial, market, auth and commercial templates inherit the new palette. Admin and dashboard are excluded.
- public/assets/site.css, nextgen.css, site.js, nextgen.js, examples.js and regenerated vendor/marketing.css and utilities.css implement the system. Native sticky positioning, animation frames, Canvas, SVG and Web Animations need no extra runtime package. The browser checks use existing Playwright and Axe. The logo SHA256 remains 9E4D10169EE42181541998018F5F1AB494A32FECE5F482948D63C8A401DC9A54.
- AGENTS.md, DESIGN.md, PRODUCT.md, docs/nextgen-v2, tests/Feature/PublicRedesignTest.php and verify.cjs cover the workflow, rules and regression checks. See the earlier public-redesign.md for the preceding functional work.

## Local evidence

The ignored storage/framework/cache/setugeo-preview/NextGen-production-QA.zip contains screens and production captures. Each name in screens ends with the viewport width. In production, index-hero, mobile-menu, tab, chapter-0 through chapter-3, playground and plans show interactive states. These are local browser captures.

- 37 Chrome page variants across 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440 and 1920 CSS pixels. No document overflow. Expected 404 on qa-missing. Four render-only fixtures cover onboarding, index, market article and fundamentals detail. The technology article used the local database. HTTP checks resolved 226 internal destinations including fragments across 150 pages. External links and protected actions are outside that crawl.
- Chrome and WebKit verified hero samples, code languages, mobile navigation, Escape, PIN changes, scrolling in both directions and reduced motion in WebKit. Chrome verified four chapters without JS. Touch emulation covered yearly sales subjects, docs search, vehicle interest, guest login and registration with plan retained. DevTools MCP confirmed sticky state, four active chapter anchors, network and console. Playwright MCP captured the local page. Context7 supplied motion guidance. Laravel Boost MCP remains incompatible with Laravel 9.
- Axe reported no violations under WCAG 2.0/2.1 A and AA tags on home, pricing, location, vehicle, contact, login, docs, market and technology news in the tested states. The homepage also passed the additional 2.2 AA tag. This does not certify full accessibility. Corrected low contrast billing and endpoint labels, missing financial samples, and the profile logout overlap.
- Local mobile Lighthouse measured 97 performance, 100 accessibility, 100 best practices and 100 SEO on home and pricing. Home LCP 2.5 s, TBT 10 ms, CLS 0. Pricing LCP 2.4 s, TBT 0 ms, CLS 0. Compression, caching and unused CSS remain opportunities. Field INP and physical devices remain unmeasured.
- 118 targeted PHPUnit tests passed with 702 assertions on isolated SQLite and array cache. Coverage included public pages, catalog, SEO, news, markets, authentication, subscription access, webhook and security checks. No live enquiry, payment, provider or production account test. Some market views had no local history and the live tracker displayed its unavailable state.

## Visual review

Internal assessment after screenshot inspection is 91/100. This is a design judgment.

|Criterion|Points|Observed evidence|
|---|---:|---|
|Visual sophistication|18/20|The city drawing and restrained terminal form a single interactive display. Some market panels are still utilitarian.|
|Product presentation|14/15|Address preview, branch diagram, trading range and vehicle blueprint have distinct content. Market history depends on available records.|
|Typography|14/15|Inter and monospace separate headings from code. Mobile data labels are compact.|
|Composition|9/10|The banking layout reverses the location example. Long plan grids remain dense.|
|Interaction|9/10|All four scroll states tracked in both directions. Motion intentionally reduces on narrow screens.|
|Mobile|9/10|Controls reflow, menu works on touch and profile overlap was corrected. Some tables require local scrolling.|
|Consistency|8/10|Shared header, palette and actions connect pages. The live tracker retains specialized feed styling.|
|Brand|5/5|Original logo matched by hash and amber actions preserved.|
|Conversion|5/5|Plan, sales subject and vehicle interest survived the tested journeys.|

## Release and rollback

1. Include both the earlier website work and the new files in a reviewed release. Build with npm ci and npm run build:public in a trusted build workspace. Run node docs/nextgen-v2/verify.cjs with local Laravel running on port 8000, Chrome and Playwright WebKit installed. Use the isolated test database for PHPUnit.
2. Back up the current release and preserve host configuration and uploads. Compare any panel edits to public/.htaccess with the incoming version before merging. Do not discard host rules. Point the web root at public. Keep QA files private.
3. Confirm the intended payment mode on staging. The local catalog explicitly indicated temporary activation without payment. Check plan visibility, sales delivery, canonical host, auth redirects and data freshness before enabling paid sales. No schema migration is required by this integration.
4. Release PHP, Blade and generated assets together after authorization. Refresh compiled views and caches using the existing deployment process. Smoke-test the public routes. To roll back, restore the previous release with matching assets and host rules, refresh compiled views and recheck login, pricing and contact.


## Navigation and illustration follow-up

The four product chapters now share one icon navigation row. Credit and authentication details live beside the playground. The location example switches illustrated street diagrams, banking uses a shared architectural SVG, matching dated index closes show the low and high range, and the planned vehicle section uses a detailed technical illustration.

Chrome and WebKit passed the chapter and playground checks after the illustration update. The following shared header revision adds a compact mobile menu, separate desktop account controls and four illustrated product links. The 118 PHP tests passed after this revision, and local HTML checks found all expected guest destinations and active links across 11 routes. The earlier screenshot archive and Lighthouse measurements predate these changes. Fresh browser verification of the final header is pending because workspace approval credits ran out and the browser control session failed to initialize.
