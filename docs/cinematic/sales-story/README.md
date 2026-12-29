# Sales story homepage preview

This is an isolated, read-only preview for a new SetuGeo homepage direction. It does not replace or alter Laravel's live homepage. Start the local app on port 8000, then run:

```powershell
php -S 127.0.0.1:8035 -t public docs/cinematic/sales-story/preview.php
```

Open `http://127.0.0.1:8035/?concept=journey` or `http://127.0.0.1:8035/?concept=atlas`.

## The two hero compositions

- **Journey** puts a real PIN code lookup beside the current sample response, then scrolls through location, bank branch and market data use cases. This is the recommended direction because the product and buyer outcome are visible together.
- **Atlas** uses the existing illuminated India artwork as a wide hero backdrop, with the same real sample response and sales actions.

Both concepts retain the SetuGeo logo and black, amber, white and neutral palette. Sections below the hero show the three supported solution groups, the vehicle offering as coming soon, a working public sample explorer, current plan starting prices from the app data and sales/signup actions.

## Review evidence

Browser captures are currently in `output/playwright/`:

- `sales-story-journey-mobile-review.png` — 390px mobile hero
- `sales-story-atlas-review.png` — 1440px Atlas hero
- `sales-story-story-middle.png` — desktop customer journey scroll state
- `sales-story-final-cta.png` — bottom conversion action

Playwright checked the journey concept at 320, 360, 390, 430, 768, 1024, 1280, 1440, 1600 and 1920px. At each width, `document.documentElement.scrollWidth` stayed within the viewport's available layout width (15px reserved by the browser scrollbar). The three story states switched their sticky imagery at the relevant chapter boundaries. The mobile menu exposed Solutions, API catalogue, Pricing, Documentation, Talk to sales and Log in.

PHP syntax checks passed for the preview router and Blade homepage. The Lighthouse MCP navigation audit did not produce a report (`NO_FCP`), so no Lighthouse score is claimed. This prototype still needs a full Axe/keyboard/browser pass, WebKit review and the user's visual approval before any Laravel route integration.

**Status: isolated preview ready for visual review; not integrated or deployed.**
