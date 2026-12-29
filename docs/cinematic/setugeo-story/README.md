+# SetuGeo story-led website study

## Direction
- Product: Indian location, banking, currency and market data APIs for product teams.
- Character: clear, grounded, useful.
- World: India at night, seen through the small data lookups inside everyday checkout and financial workflows.
- Moments: a public PIN example resolves to a locality; an IFSC example resolves to a bank branch.
- Signature: one amber data path connects a customer question to its API answer.

## Reference and design decision
The [Enlighten homepage](https://enlighten.com/) gives the story a useful order: a specific proposition, platform overview, selectable capabilities, expertise, domains and a direct sales close. This study uses that information rhythm with SetuGeo's product truth and palette. It does not reuse Enlighten copy, identity, images or defense concepts.

Opening A starts with the real checkout example and shows the input and returned locality immediately. Opening B starts with the wider catalogue and uses the same India image and product controls. The lower story follows address, branch and market data, then explains the API path and gives sales, plans, docs and account actions.

## Verified content sources
- `config/solutions.php`: live solution descriptions and planned RC/challan status.
- `config/public_examples.php`: public PIN, IFSC and equity sample records.
- `DESIGN.md`: black, white, amber, Inter, original logo, named routes and responsive rules.
- `routes/web.php` and `docs/nextgen-v2/routes.md`: catalogue, product, docs, plans, account, about and enquiry destinations.

No testimonials, customer logos, adoption metrics, performance promises, coverage counts, or conversion claims are added. PIN data suggests a locality only. IFSC data does not verify an account. Planned vehicle APIs remain marked planned.

## Page-by-page plan
1. Home: clarify the proposition, show one real workflow, route visitors by solution, and give sales a clear path. This preview is the first page.
2. API catalogue: help visitors browse by job, compare endpoints and inspect public examples.
3. Solution pages: Pincode & Address, Banking & Currency, Stocks & Mutual Funds; keep the planned RC/challan page an interest path.
4. Pricing and signup: retain the active plan catalog, billing periods, eligibility, identifiers, payment and authentication behaviour.
5. Documentation and developer pages: preserve API routes, examples, auth requirements, code samples and existing metadata.
6. About, contact, FAQ, legal, status and market pages: update the shared system page-by-page while retaining each route's purpose and data behavior.

## Preview
From the project root:
```powershell
php -S 127.0.0.1:8032 -t .
```
Open `http://127.0.0.1:8032/docs/cinematic/setugeo-story/`. Links to SetuGeo pages expect the Laravel app on port 8000. The preview is standalone; no public routes or templates have changed.

## Visual approval evidence
Review captures are stored privately under `storage/framework/cache/setugeo-story/`:
- `home-a-desktop.png`, `home-b-desktop.png`: compare both opening compositions.
- `home-full-desktop.png`, `home-full-mobile.png`: full-page story views.
- `home-tablet.png`, `home-a-320.png`, `home-b-mobile.png`: tablet and narrow/mobile checks.
- `home-a-webkit-desktop.png`, `home-a-webkit-mobile.png`: WebKit spot checks.

Browser review: Chromium and WebKit at 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440, 1600 and 1920 px; no horizontal page overflow. Tested hero switching, PIN and IFSC sample selectors, and mobile menu state. Public route GETs for the home, catalogue, solution pages, pricing, docs, about, contact, FAQ, legal, status and registration returned 200 from the local Laravel app. No forms, purchases, or sign-in actions were submitted.

Axe WCAG 2.1 AA checks reported 0 violations for desktop A (23 passed, 2 incomplete) and mobile B (21 passed, 2 incomplete). The visible keyboard focus ring was inspected. Lighthouse mobile reported accessibility 100, best practices 100 and SEO 63; the sole SEO failure is the intentionally `noindex` preview. Chrome's local performance trace measured LCP 394 ms and CLS 0.00 at 1x CPU and unthrottled network; there is no field data. The trace estimates 380.5 kB of potential image savings, so image delivery needs a production asset pass. These are local synthetic checks, not field metrics or physical-device results.

Approval status: pending. The two hero openings and this shared visual system need user review before route integration.

