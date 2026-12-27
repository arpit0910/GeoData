See the [approved amber design and current browser review](../cinematic/implementation.md) for the latest homepage and solution views.

# SetuGeo NextGen · visual approval

The split concept was approved for implementation and integrated into the local Laravel site. [Open the site](http://127.0.0.1:8000/) · [Implementation, tests and release notes](delivery.md). No deployment.

## Archived preview checkpoint

[Open selected homepage](http://127.0.0.1:8026/) · [Alternative](http://127.0.0.1:8026/atlas.html) · [Location product](http://127.0.0.1:8026/location.html) · [Tokens](http://127.0.0.1:8026/system.html) · [Audit](audit.md) · [Routes](routes.md)

## Creative comparison and findings

The selected split places the title and conversion controls beside a working demonstration. The alternate uses a full-width editorial introduction over a landscape model and separate response panel. At desktop width the split makes the API selector and result easier to scan as one object. On mobile the navigation collapses, the demo follows the title and each product keeps its own visual. The map is a schematic city, not surveyed street geography. The charts and NAV labels use stored dated observations. RC verification remains planned.

The design uses the repository's original logo (hash in ../public-routes.md), Inter variable and a system monospace stack. Geist and Manrope were considered, with existing Inter retained for its installed font, legibility and brand continuity. Design tokens in design.css use #030303, #111, #191919, #292929, #b2b2b7, #fff and #ffae21 with #ffc257 hover. Financial green and red mark movements. Primary heading sizes cap at 104px on desktop and 52px on mobile. The responsive grid caps at 1560px. Each chapter owns its visual, with sticky navigation only on wide displays. Motion is limited to short state transitions and disabled for reduced motion. No GSAP dependency was needed for native scrolling.

## Skills and browser evidence

The 11 project skills were enabled and their instructions inspected. See [sources and invocation paths](../codex-environment.md). The audit records unavailable specialists.

- $unslop and $frontend-design drove the city model, fixed amber identity and two compositions. $ui-ux-pro-max informed touch, reduced motion and layout checks. The general documentation-landing preset conflicted with the product brief and was discarded.
- $laravel-best-practices informed the namespaced Blade include and server-rendered commercial data. $tailwindcss-development informed the Tailwind 3 compatibility check. The isolated preview uses scoped CSS and no new build framework.
- $web-design-guidelines and $design-slop review identified registration links differentiated by colour alone, mobile copy control wrapping and financial scenes with no evidence. The links now have underlines, copy moves to the response header at narrow widths, and market observations come from existing sources. Fixed a fund selection JS error. Removed a duplicate logo download and repeat canvas rendering.
- $playwright and local Playwright Test covered desktop, mobile, interaction and scroll verification. Playwright MCP opened the baseline and preview, inspected snapshots and resized the viewport. Chrome DevTools MCP confirmed all four active chapter anchors, sticky navigation, console and network activity. Context7 supplied Blade include and GSAP matchMedia guidance. Its Laravel result was newer than the installed framework, so the Laravel 9 renderer was the compatibility check.
- $product-marketing and $cro informed developer signup, enterprise sales links and a task-led opening. $seo-audit informed the URL and crawlability check. The static preview stays noindex.

## Measurements and limits

- Baseline 115 PHP tests / 685 assertions passed. 62 local link and fragment destinations passed. Chrome and WebKit exercised the homepage from 320 to 1920px. No document overflow, failed resources or page exceptions in the final run. Automated checks cover four sample types, response languages, menu dismissal, forward and reverse chapter navigation, PIN changes and a no-JS chapter check. Four chapters stayed readable with JS disabled. No real submissions, payment processing, physical device verification or field INP measurement.
- Axe WCAG tags returned zero violations for the tested homepage state. This is not a conformance certification. Synthetic mobile Lighthouse on the static preview scored 96 performance on home and 100 on location, 100 accessibility and best practices on both. LCP was 1.6 s and 1.5 s respectively, CLS 0 on both. SEO scored 58 due to noindex and the isolated static server's missing robots file. Verify indexability on the approved Laravel integration.
- Screenshots and metrics live under storage/framework/cache/setugeo-preview/ and in the local review archive. The full site acceptance score, production performance and remaining connected page review are deferred until approval. Do not use this preview as a production release.

## Local reproduction

From the repository root, keep Laravel on port 8000. Run the following in separate terminals as needed.

```sh
php docs/nextgen-v2/render.php
php -S 127.0.0.1:8026 -t storage/framework/cache/setugeo-preview/v2
node docs/nextgen-v2/check.cjs
```

The renderer snapshots local public plans and market rows at render time. The preview links to the running Laravel site for existing account, sales, transaction and detail routes. Stop the port 8026 server to retire the preview. These are separate from the integrated Laravel templates.

Changes for this checkpoint include AGENTS.md, concept.blade.php, journey.blade.php, render.php, demo.js, design.css, check.cjs, audit.md and this document. No new package or backend changes. Earlier staged preview files predate this refinement.
