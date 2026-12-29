# Homepage reference pass

Date: 2026-12-28

## Reference and direction

Reviewed the public [Enlighten homepage](https://enlighten.com/). Its visual sequence is a restrained navigation, one large centered statement, a wide product image, a short platform introduction, capability links, and a clear contact action. This SetuGeo pass uses that pacing and hierarchy with SetuGeo's black, white, neutral and `#ffae21` palette. It keeps `public/assets/img/logo.png` unchanged and uses the existing India-at-night artwork.

## Homepage implementation

- Replaced the dashboard-style split opening with a centered headline and a full-width India image.
- Added three concrete inputs (PIN code, IFSC and Nifty 50) to connect the story to current product examples.
- Added usable PIN and IFSC sample shortcuts into the existing explorer. The shortcut chooses the relevant API group and request parameter.
- Rewrote the hero to name the product and its data groups, with direct API and sales actions.
- Simplified the shared header to APIs, Pricing, Docs, Talk to sales and Log in, with no nested menus.
- Exposed monthly starting prices from the active plan catalog on the homepage; full plan coverage and billing cycle details remain on Pricing.
- Reframed the API groups as editorial rows, retained the catalogue, developer guide, current pricing and sales routes, and labeled vehicle services Coming soon.
- Simplified the shared header and made the mobile menu keyboard dismissible. Kept the original SetuGeo logo asset.
- Preserved the homepage's public route and its existing section anchors.

## Browser evidence

Preview: `http://127.0.0.1:8000/` (local only)

Screenshots are private local artifacts under `storage/framework/cache/setugeo-story/`:

- `revamp-sales-1440.png` — desktop opening
- `revamp-sales-full-1440.png` — full page with live starting prices
- `revamp-sales-390.png` — mobile opening

Checked viewport widths 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440, 1600 and 1920 CSS px. No horizontal overflow was found. Exercised the IFSC shortcut at 1024 px and confirmed the explorer changed to `bank/ifsc/` with the chosen request parameter. Mobile navigation open/close and Escape behavior were previously checked at 390 px.

Chrome Lighthouse navigation audits at 1x emulation: desktop (1024 px) Accessibility 100, Best Practices 100, SEO 100; mobile (390 px) Accessibility 100, Best Practices 100, SEO 100. Both passed 50 checks with 0 failures. The latest desktop performance trace at 1024 px observed LCP 483 ms and CLS 0.00, with no CPU or network throttling. CrUX field data is unavailable for the local route. These are local synthetic checks, not production or field metrics.

## Connected public page review

Inspected desktop (1440 px) and mobile (390 px) renders for `/`, `/about`, `/apis`, `/pricing`, `/docs`, all three active `/solutions/*` routes, `/contact`, the six public `/market/*` listing routes, `/technology-news`, `/faq`, `/status`, `/terms`, `/privacy`, `/login` and `/register`. All returned a page heading and shared branded navigation; no document-level horizontal overflow appeared at 390 px. Captures are stored privately beside the homepage screenshots as `page-<route>-1440.png` and `page-<route>-390.png`.

Mobile Lighthouse navigation audits also passed for `/apis` (100 accessibility, 100 best practices, 100 SEO; 58 checks), `/pricing` (100/100/100; 61 checks) and `/solutions/pincode-address` (100/100/100; 57 checks). The first `/docs` audit found three small heading-order defects in non-heading labels. Those labels are now paragraphs. The rerun passed 63 checks with 100 accessibility, best practices and SEO scores; the browser console had no errors. The other routes retain their working purpose-specific layouts and real data tables or forms.

Feature checks: `PublicPagesTest` passed (5); `PublicCatalogTest`, `SolutionsTest`, `SeoIndexingTest` passed in individual runs; `PublicRedesignTest` passed (7). `npm run build:public` and `php artisan optimize:clear` completed.

## Review status and next scope

The working local prototype and the primary connected public journey have been reviewed at desktop and mobile sizes. The latest pass updates the sales story, simplifies navigation, exposes current starting prices earlier, and fixes docs heading semantics. It verifies the catalogue, pricing, docs, solutions, contact, market, news, FAQ, status, legal and account entry routes without replacing their business flows. Rollout and final visual approval remain pending. No deployment was performed.
