# SetuGeo website development

These rules are mandatory for every website task in this repository. Setup-only tasks and audits must stay within their requested scope. Preserve unrelated project instructions.

## Execution order

Before implementing frontend changes, activate the relevant project skills. Read each applicable `.agents/skills/<name>/SKILL.md` and its required references. Prefer the project copy when a user-level copy has the same name. Follow this order when guidance overlaps.

1. Preserve SetuGeo's brand, business requirements and approved direction. Keep `public/assets/img/logo.png` byte-for-byte, including the satellite, colours, proportions and wordmark. The NextGen V2 identity uses the original black, amber (#ffae21, hover #ffc257), white and neutral surfaces. The V2 brief supersedes the earlier navy visual reference. Never invent capabilities, pricing, data, customers or statistics. Obtain visual approval for the V2 homepage and shared system before rollout.
   Existing architecture, business logic and security requirements take precedence over all design recommendations.
2. Use `$unslop` as the primary creative approach. Audit the actual interface first. Derive the design from the product, users and real data. Reject generic SaaS templates, stock mockups, repeating card layouts and filler.
3. Apply `$frontend-design` to composition, typography, hierarchy, imagery and interaction.
4. Use `$ui-ux-pro-max` for responsive behaviour, accessibility, touch targets and usable interface states. Keep the brand ahead of generated palettes.
5. Use Laravel Boost guidance through `$laravel-best-practices` and `$tailwindcss-development` for relevant tasks. Verify compatibility with the installed Laravel 9, Blade, Mix and Tailwind 3 stack. Boost MCP is unsupported on this Laravel version. Do not upgrade the framework to install it. Keep Laravel layouts, named routes and reusable Blade components. Do not introduce React or Next.js solely for design work.
6. Use Context7 to resolve the library and query version-specific technical documentation. Verify against installed sources and official versioned docs, especially for Laravel 9. Never send secrets or private source to a documentation service.
7. Apply `$web-design-guidelines` to keyboard, forms, navigation, semantics, performance and responsive UI.
8. Use `$design-slop` for an independent review against the brief. Record specific defects and user impact, correct them and inspect again.
9. Use `$playwright`, Playwright MCP and Chrome DevTools MCP for actual browser verification. Inspect screenshots as well as the DOM, console, network and layout.
10. Measure representative pages with Lighthouse and axe-core. Record conditions, results and unresolved issues. Automated checks must be supplemented with keyboard and visual review.
11. Use `$product-marketing`, `$cro` and `$seo-audit` for positioning, sales and signup journeys, and search visibility. Keep claims grounded in actual application data.

## Implementation and verification

- Protect existing backend functionality, API contracts, permissions, authentication, subscriptions, payments, pricing, credits, databases, scheduled jobs, market integrations and admin flows. Preserve public URLs, metadata and indexing. Label examples and planned features. Vehicle services remain coming soon unless supported by the backend.
- Inventory every connected page and verify every route and CTA in the affected journeys. Test loading, empty, success, error and signed-in/out states where applicable. Use safe local fixtures or isolated test accounts. Never make real purchases or send live enquiries for QA.
- Use GSAP and its bundled ScrollTrigger only for purposeful motion. Support reduced motion, keyboard users, native scrolling and a readable fallback. Inspect each scroll-driven interaction at entry, intermediate chapters, transitions and release, in both directions. Check sticky offsets and unexpected blank areas.
- Capture and inspect real desktop, tablet and mobile screenshots for every connected page. Include narrow screens, expanded menus, relevant controls and multiple scroll positions. Test horizontal overflow, clipping, focus visibility, contrast, zoom, touch and navigation. Distinguish emulation from physical devices.
- Run relevant Laravel regression tests with an isolated database. Rebuild public assets with `npm run build:public` when their inputs change. Review generated changes and preserve existing work. Keep secrets, private captures and local configuration out of Git.
- Never mark frontend work complete on build success alone. Provide screenshot locations, routes and flows tested, browser and performance results, remaining limitations and approval status. A tooling smoke test does not verify the product. Do not deploy without authorization.

## NextGen review gates

- Explore two distinct hero compositions in a browser. Present the selected functional homepage, representative product, mobile view and scroll states for visual approval. Keep changes isolated until approval.
- For each major section, capture real desktop and mobile views, inspect composition and interactions, critique, correct issues and recapture. Include tablet views and test each connected page. Maintain evidence and limitations in `docs/nextgen-v2/`.
- Target WCAG 2.2 AA. Check keyboard operation, focus, labels, contrast, zoom, accessible chart alternatives, reduced motion and touch targets. Target mobile LCP ≤ 2.5 s, CLS ≤ 0.1 and INP ≤ 200 ms. Record Lighthouse performance (90+), accessibility and SEO (95+). Separate field data from synthetic metrics.

See [Codex environment and installation report](docs/codex-environment.md) for versions, commands, upstream sources and limitations.

The split NextGen composition was approved for integration. Preserve its product explorer, named sales routes and sample labels. Run `node docs/nextgen-v2/verify.cjs` against the local app on port 8000 when changing the interactive journey. Recheck secondary pages and activation flows separately.

## Cinematic public website workflow

The new journey requires fresh visual approval before applying it to Laravel routes. Keep previews in docs/cinematic with rendered files under private storage. Preserve the earlier rules and use this order for cinematic work.

1. SetuGeo product truth, original satellite and wordmark proportions, neutral black, white and #ffae21.
2. Laravel architecture, authorization, privacy and commercial rules.
3. $unslop
4. $frontend-design
5. $setugeo-creative-direction
6. $ui-ux-pro-max
7. $scroll-storytelling
8. $interactive-product-visualization
9. Laravel Boost guidance via $laravel-best-practices and $tailwindcss-development. Confirm versions with Context7 and the project source.
10. $web-design-guidelines
11. $setugeo-conversion-design with relevant marketing skills.
12. $design-slop
13. $cinematic-website-qa
14. Inspect actual browser output, correct defects and repeat.

Read each relevant SKILL.md before work. Storyboard the transformation from input through the API to the business outcome. Drive shared visual transitions with GSAP and ScrollTrigger using native scrolling. Test fast and reverse movement, history, reduced motion, touch, keyboard, no JS, resize and reload. Keep content and actions usable without the timeline. Test Chromium and WebKit at 320, 360, 375, 390, 414, 430, 768, 1024, 1280, 1440, 1600 and 1920 pixels. Measure performance, check Axe and record mobile and desktop scroll evidence. Preserve real catalog pricing, log no personal data or request values and never claim a conversion gain without measurements. Present the working prototype to the user before rollout.
