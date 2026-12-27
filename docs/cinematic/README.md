See the [approved amber implementation](implementation.md) for the current website. The study below is archived.

# SetuGeo • The journey of data

[Interactive prototype](http://127.0.0.1:8031/) · [Current implementation](http://127.0.0.1:8000/) · [Route inventory](../nextgen-v2/routes.md) · [Existing environment](../codex-environment.md)

## Laravel integration

See [the implemented site and browser checks](implementation.md). The material below documents the earlier standalone prototype.

## Original prototype review

Approve or revise the opening typography, amber landscape, location-to-IFSC transition, market scale and mobile rhythm before building on the public routes. The eight scenes are a working design study. The catalogue, discovery assistant, coverage explorer, full workflows, calculator, plan recommendations, enterprise experience and connected-page rollout belong to the subsequent approved phases. No server changes, commercial changes, tracking, deployments or database migrations are part of the study.

## Evidence and storyboard

The local review directory is storage/framework/cache/setugeo-preview. Open SetuGeo-storyboard.html for 11 annotated pairs of actual desktop and phone frames, SetuGeo-journey.html for a self-contained copy of the interaction and frames/walkthrough.webm for a Chromium recording. External application links require the Laravel server on port 8000. The review archive includes tablet frames. The drawings are schematic. The hero labels identify examples, not service coverage or live traffic.

The opening city links move into structured address and banking responses. The amber marker follows the selected example. Eleven columns follow the chosen IFSC characters, with bank, reserved and branch segments. They compress into the next endpoint and an index scale with a dated close. The chart only draws the supplied open, high, low and close. The separate NAV selection has no invented price series. Vehicle registration is an interest form only. Code, checkout and pricing scenes demonstrate the next steps. The two sample endpoints use the last successful key and can be copied locally. No credentials are transmitted.

## Audit and creative decisions

- [Divith Chhajed](https://divithchhajed.com/) was opened via Playwright MCP and DevTools MCP. A first inspection returned an empty document during loading. Follow-up Chrome captures at five positions on desktop and mobile show a loading counter, delayed type and silhouette, a text reveal, moving circular marks, animated numbers and large service rows on one continuous dark surface. The recurring symbol and persistent navigation provide orientation. Use that principle with one data path. Avoid delaying the first action. No reference code or assets were copied. Capture timing is observational, not an audit of the reference's implementation.
- [Public SetuGeo](https://setugeo.com/) loaded after a timeout on the first attempt. The full desktop and mobile captures and local header inspection show the existing compact playground, product tabs, repeated two-column explanations, a second playground and a long plan grid. Individual interactions work, but they reset at each section. The trial carries the selected record forward and makes the illustration span the browser. Current routes remain available for direct purchase and developer reference. Laravel reports 464 routes.
- The original public/assets/img/logo.png remained byte-identical, SHA256 9E4D10169EE42181541998018F5F1AB494A32FECE5F482948D63C8A401DC9A54. The existing approved #ffae21 token is used over black and neutral surfaces with local Inter. No new font, stock image or second animation engine.
- unSlop and Frontend Design informed the shared landscape and readable product language. UI/UX Pro Max, Web Design Guidelines and Design Slop informed the viewport review. Fixes included overlapping mobile labels, an empty transition into market data, low-contrast details behind type and excess startup work. Copywriting and product marketing informed the immediate address and banking tasks. Pricing and conversion guidance kept registration and sales distinct. The custom storytelling and visualization workflows governed sample fidelity, native scrolling and reversal.

## Capabilities and provenance

Invoke any project skill as $ followed by the name below. Each lives in .agents/skills/<name>/SKILL.md. Codex skills/list reported 23 enabled with zero errors. The supplied Python checker lacked PyYAML. The installed YAML parser separately checked frontmatter, naming and descriptions.

- Existing design and QA skills are $unslop, $frontend-design, $ui-ux-pro-max, $design-slop, $web-design-guidelines and $playwright. Framework guidance uses $laravel-best-practices and $tailwindcss-development. Existing commercial guidance uses $cro, $product-marketing and $seo-audit. See the environment report for source revisions. User-level discovery also found the system skill tools, imagegen, openai-docs, graphify, impeccable, caveman, megacave, ultracave and duplicate design skills. Project copies take priority here.
- New SetuGeo workflows are $setugeo-creative-direction, $scroll-storytelling, $interactive-product-visualization, $setugeo-conversion-design and $cinematic-website-qa.
- New marketing skills are $copywriting, $pricing, $signup, $onboarding, $site-architecture, $analytics and $conversion-tracking. Copied individual directories and the MIT license from the inspected [marketing collection](https://github.com/coreyhaines31/marketingskills/tree/52e78c716af775e50b80f72025413872aa0b09b5/skills). Optional Python recipe tools and third-party tracking templates were not executed or added to the website. [OpenAI skills](https://github.com/openai/skills/tree/49f948faa9258a0c61caceaf225e179651397431) already supplied browser and system capabilities. No duplicate installation.
- Playwright MCP negotiated 25 tools including navigation, snapshot and screenshot. Chrome DevTools MCP exposed 38 and verified the local heading, width and console. Context7 resolved GSAP and queried matchMedia. Laravel Boost MCP still requires a newer framework than installed Laravel 9.52.21. No framework upgrade.
- Existing [GSAP](https://github.com/greensock/GSAP) 3.15.1 and [ScrollTrigger](https://gsap.com/docs/v3/Plugins/ScrollTrigger/) 3.15.1 use the upstream standard license. Deferred local files drive a single timeline of chapter heights. Sticky HTML and Canvas 2D support native scrolling. Reducing motion or enabling data saving switches to discrete states. HTML remains readable without JS.
- Reviewed [Lenis](https://github.com/darkroomengineering/lenis), [Three.js](https://github.com/mrdoob/three.js), [Lottie](https://github.com/airbnb/lottie-web), [Motion](https://github.com/motiondivision/motion) and [SVG Path Commander](https://github.com/thednp/svg-path-commander) (MIT). Native input, projected geometry and direct path drawing cover this study. No exported After Effects assets or second timeline are needed. [ECharts](https://github.com/apache/echarts) (Apache 2.0) would add weight for the available single-session values. No new npm or Composer packages.

## Results and limits

Chrome and WebKit exercised 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440, 1600 and 1920 CSS pixels. The scripted runs found no page overflow or unhandled page errors. Tested forward, reverse and intermediate positions, fast jumps, resizing, restored banking position, history, keyboard, reduced motion, touch taps, sample validation, market selection, checkout locality and no-JS visibility. Browser emulation only. No physical phone, low-end device or real-user INP measurement. The recording script sampled 90 scroll steps in headless Chrome. Median frame interval was about 15 ms, p95 about 24 ms and worst about 74 ms, so isolated dropped frames remain possible.

Axe found no violations for the tested tags and state. This is not certification. Simulated mobile Lighthouse on the private preview improved from 84 to 96 performance after startup changes. LCP changed from 4.2 to 2.5 s and TBT from 90 to 30 ms. CLS was 0. Accessibility and best practices scored 100. SEO was 58 because the private preview is deliberately noindex and lacks a production robots file. Recheck after public integration. All 15 unique links to the local Laravel site responded successfully. The selected PHP regression suites passed 118 tests with 702 assertions. No live checkout, sales submission or account creation.

No existing browser analytics tag was found in the checked public templates and JS. Post-approval, measure distinct visits through chapter engagement, demo success, documentation, plan selection, signup and enquiry. Count completion only on confirmed server success. Use aggregate product and action names only, exclude input values, keys and personal information. Establish baselines before reporting any uplift.

## Files, reproduction and rollback

AGENTS.md records the new priority. Twelve skill directories and this docs/cinematic directory contain the new work. render.php reads local public data, story.blade.php, story.css and story.js implement the preview. check.cjs tests the matrix, record.cjs creates video, review.cjs builds portable review files. No public template or route was replaced.

From the project root with existing dependencies, local Laravel on port 8000 and Playwright browser binaries available, run:

```
php docs/cinematic/render.php
php -S 127.0.0.1:8031 -t storage/framework/cache/setugeo-preview/cinema
```

In a second shell run:

```
node docs/cinematic/check.cjs
node docs/cinematic/record.cjs
node docs/cinematic/review.cjs
```

Keep private output outside the document root. Stop the preview server to retire it. No production rollback is needed. After approval, integrate behind a reversible release, retain the prior templates and assets together, test staging sales and plan eligibility and restore the prior bundle if necessary.

